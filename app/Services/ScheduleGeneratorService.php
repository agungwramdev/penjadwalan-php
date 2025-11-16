<?php

namespace App\Services;

use App\Models\Schedule;
use App\Models\ScheduleGenerator;
use App\Models\Resource;
use App\Models\Organization;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class ScheduleGeneratorService
{
    /**
     * Generate jadwal otomatis
     * Mendukung dua mode: fixed (dari template) dan random (acak)
     *
     * @param ScheduleGenerator $generator
     * @return array ['success' => bool, 'message' => string, 'schedules_created' => int]
     */
    public function generateSchedules(ScheduleGenerator $generator): array
    {
        try {
            // Dispatch berdasarkan schedule_mode
            if ($generator->schedule_mode === 'fixed') {
                return $this->generateFromTemplate($generator);
            } else {
                return $this->generateRandom($generator);
            }
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
                'schedules_created' => 0
            ];
        }
    }

    /**
     * Generate jadwal dari template (fixed mode)
     */
    private function generateFromTemplate(ScheduleGenerator $generator): array
    {
        try {
            $organization = $generator->organization;

            // Get organization work configuration
            $workDays = $organization->work_days;
            if (is_string($workDays)) {
                $workDays = json_decode($workDays, true);
            }
            $workDays = $workDays ?? ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];

            // Load templates
            $templates = $generator->templates()
                ->where('week_number', 1)
                ->get()
                ->groupBy('day_of_week');

            if ($templates->isEmpty()) {
                return [
                    'success' => false,
                    'message' => 'Tidak ada template jadwal yang dikonfigurasi',
                    'schedules_created' => 0
                ];
            }

            $startDate = Carbon::parse($generator->start_date);
            $endDate = Carbon::parse($generator->end_date);
            $schedulesCreated = 0;
            $errors = [];

            // Loop setiap tanggal dalam periode
            $currentDate = $startDate->copy();
            while ($currentDate->lte($endDate)) {
                $dayName = $currentDate->format('l');

                // Jika ada template untuk hari ini
                if (isset($templates[$dayName])) {
                    foreach ($templates[$dayName] as $template) {
                        try {
                            $resource = $template->resource;
                            $startDateTime = $currentDate->copy()->setTimeFromTimeString($template->start_time);
                            $endDateTime = $currentDate->copy()->setTimeFromTimeString($template->end_time);

                            // Check conflict
                            $conflict = Schedule::where('resource_id', $resource->id)
                                ->whereDate('start_time', $currentDate->toDateString())
                                ->where(function ($query) use ($startDateTime, $endDateTime) {
                                    $query->whereBetween('start_time', [$startDateTime, $endDateTime])
                                        ->orWhereBetween('end_time', [$startDateTime, $endDateTime])
                                        ->orWhere(function ($q) use ($startDateTime, $endDateTime) {
                                            $q->where('start_time', '<=', $startDateTime)
                                                ->where('end_time', '>=', $endDateTime);
                                        });
                                })
                                ->exists();

                            if ($conflict) {
                                $errors[] = "Resource {$resource->name} bentrok pada {$currentDate->format('Y-m-d')} {$template->start_time}";
                                continue;
                            }

                            $durationMinutes = $endDateTime->diffInMinutes($startDateTime);
                            $durationHours = round($durationMinutes / 60, 2);

                            Schedule::create([
                                'organization_id' => $organization->id,
                                'department_id' => $resource->department_id,
                                'resource_id' => $resource->id,
                                'title' => "{$generator->name} - {$resource->name}",
                                'description' => "Auto-generated dari {$generator->name}",
                                'start_time' => $startDateTime,
                                'end_time' => $endDateTime,
                                'day_of_week' => $dayName,
                                'duration_hours' => $durationHours,
                                'status' => 'scheduled'
                            ]);

                            $schedulesCreated++;
                        } catch (\Exception $e) {
                            $errors[] = "Error membuat jadwal: {$e->getMessage()}";
                        }
                    }
                }

                $currentDate->addDay();
            }

            return [
                'success' => true,
                'message' => "Jadwal berhasil dibuat: {$schedulesCreated} jadwal" . (count($errors) > 0 ? " (" . count($errors) . " error)" : ""),
                'schedules_created' => $schedulesCreated,
                'errors' => $errors
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
                'schedules_created' => 0
            ];
        }
    }

    /**
     * Generate jadwal acak (random mode)
     * Setiap hari kerja, MULTIPLE guru mengajar untuk full day coverage (07:30-15:00)
     * Strategi: Distribusikan multiple guru per hari agar seluruh jam kerja terisi
     */
    private function generateRandom(ScheduleGenerator $generator): array
    {
        try {
            // Get organization work configuration
            $organization = $generator->organization;

            // Handle work_days - bisa string atau array
            $workDays = $organization->work_days;
            if (is_string($workDays)) {
                $workDays = json_decode($workDays, true);
            }
            $workDays = $workDays ?? ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];

            // Get assigned resources
            $assignedResources = $generator->assigned_resources;
            if (is_string($assignedResources)) {
                $assignedResources = json_decode($assignedResources, true);
            }
            $assignedResources = $assignedResources ?? [];

            if (empty($assignedResources)) {
                return [
                    'success' => false,
                    'message' => 'Tidak ada resource yang di-assign',
                    'schedules_created' => 0
                ];
            }

            // Parse times
            $startDate = Carbon::parse($generator->start_date);
            $endDate = Carbon::parse($generator->end_date);
            $startTime = Carbon::createFromFormat('H:i', $generator->start_time);
            $endTime = Carbon::createFromFormat('H:i', $generator->end_time);
            $totalWorkingMinutesPerDay = abs($endTime->diffInMinutes($startTime));

            $schedulesCreated = 0;
            $errors = [];

            // Hitung total hari kerja dalam periode
            $currentDate = $startDate->copy();
            $totalWorkDays = 0;
            while ($currentDate->lte($endDate)) {
                if (in_array($currentDate->format('l'), $workDays)) {
                    $totalWorkDays++;
                }
                $currentDate->addDay();
            }

            if ($totalWorkDays === 0) {
                return [
                    'success' => false,
                    'message' => 'Tidak ada hari kerja dalam periode yang ditentukan',
                    'schedules_created' => 0
                ];
            }

            // Build resources list dengan jam per minggu
            $resourceSchedules = [];
            $totalHoursPerWeek = 0;

            foreach ($assignedResources as $resourceData) {
                $resourceId = $resourceData['resource_id'];
                $hoursPerWeek = $resourceData['assignment_hours_per_week'] ?? $resourceData['assignment_hours_per_day'] ?? 0;

                if ($hoursPerWeek <= 0) {
                    continue;
                }

                $resource = Resource::find($resourceId);
                if (!$resource) {
                    $errors[] = "Resource ID {$resourceId} tidak ditemukan";
                    continue;
                }

                $resourceSchedules[] = [
                    'resource' => $resource,
                    'hoursPerWeek' => $hoursPerWeek,
                    'hoursPerDay' => $hoursPerWeek / 5, // Rata-rata jam per hari (5 hari kerja)
                    'remainingHours' => $hoursPerWeek, // Track sisa jam yang perlu dijadwalkan
                ];
                $totalHoursPerWeek += $hoursPerWeek;
            }

            if (empty($resourceSchedules)) {
                return [
                    'success' => false,
                    'message' => 'Tidak ada resource dengan jam kerja > 0',
                    'schedules_created' => 0
                ];
            }

            // Hitung berapa guru yang dibutuhkan per hari untuk full coverage
            $workingHoursPerDay = $totalWorkingMinutesPerDay / 60; // Misal: 7.5 jam (07:30-15:00)

            // Strategy: Batasi jam per guru per hari ke ~2.5 jam untuk diversifikasi
            // Total jam yang bisa diisi per hari dengan maksimal 2.5 jam per guru
            $maxHoursPerTeacherPerDay = 2.5;
            $teachersPerDay = max(2, ceil($workingHoursPerDay / $maxHoursPerTeacherPerDay));

            // Loop setiap hari kerja dan alokasikan MULTIPLE guru untuk full day coverage
            $currentDate = $startDate->copy();
            $resourceIndex = 0;

            while ($currentDate->lte($endDate)) {
                if (in_array($currentDate->format('l'), $workDays)) {
                    // Alokasikan multiple resources untuk hari ini
                    // Setiap hari, ambil 2-3 guru bergilir untuk coverage penuh
                    $hoursScheduledToday = 0;

                    // Limit per teacher per day to ~2.5 hours for no conflict
                    $maxHoursPerTeacherPerDay = 2.5;

                    for ($i = 0; $i < $teachersPerDay && $hoursScheduledToday < $workingHoursPerDay; $i++) {
                        // Cari resource dengan remaining hours terbanyak
                        $bestResourceIndex = $this->findBestResourceForDay(
                            $resourceSchedules,
                            $workingHoursPerDay - $hoursScheduledToday
                        );

                        if ($bestResourceIndex === -1) {
                            break;
                        }

                        $assigned = $resourceSchedules[$bestResourceIndex];

                        // Tentukan jam yang bisa dialokasikan:
                        // 1. Tidak lebih dari hours per day (rata-rata jam per hari)
                        // 2. Tidak lebih dari max 2.5 jam per hari (avoid conflicts)
                        // 3. Tidak lebih dari kebutuhan sisa untuk hari ini
                        $remainingHoursNeeded = $workingHoursPerDay - $hoursScheduledToday;

                        $hoursToAllocate = min(
                            $assigned['hoursPerDay'],
                            $maxHoursPerTeacherPerDay,
                            $remainingHoursNeeded
                        );

                        // Pastikan minimal 30 menit
                        if ($hoursToAllocate >= 0.5) {
                            $scheduledCount = 0;
                            $this->scheduleResourceForDay(
                                $assigned['resource'],
                                $generator,
                                $organization,
                                $currentDate->copy(),
                                $hoursToAllocate,
                                $startTime,
                                $endTime,
                                $totalWorkingMinutesPerDay,
                                $errors,
                                $scheduledCount
                            );

                            $schedulesCreated += $scheduledCount;
                            $hoursScheduledToday += $hoursToAllocate;
                            $resourceSchedules[$bestResourceIndex]['remainingHours'] -= $hoursToAllocate;
                        }

                        $resourceIndex++;
                    }
                }
                $currentDate->addDay();
            }

            return [
                'success' => true,
                'message' => "Jadwal berhasil dibuat: {$schedulesCreated} jadwal" . (count($errors) > 0 ? " (" . count($errors) . " error)" : ""),
                'schedules_created' => $schedulesCreated,
                'errors' => $errors
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
                'schedules_created' => 0
            ];
        }
    }

    /**
     * Cari resource terbaik untuk dijadwalkan hari ini
     * Prioritas: resource dengan remaining hours terbanyak
     */
    private function findBestResourceForDay(array &$resourceSchedules, float $hoursNeeded): int
    {
        $bestIndex = -1;
        $maxRemaining = 0;

        foreach ($resourceSchedules as $index => $resource) {
            if ($resource['remainingHours'] > 0 && $resource['remainingHours'] > $maxRemaining) {
                $maxRemaining = $resource['remainingHours'];
                $bestIndex = $index;
            }
        }

        return $bestIndex;
    }

    /**
     * Schedule resource untuk 1 hari kerja dengan full coverage
     * Distribusikan jam ke slot pagi dan/atau siang untuk coverage penuh
     */
    private function scheduleResourceForDay(
        Resource $resource,
        ScheduleGenerator $generator,
        Organization $organization,
        Carbon $date,
        float $hoursPerDay,
        Carbon $startTime,
        Carbon $endTime,
        int $workingMinutesPerDay,
        array &$errors,
        int &$schedulesCreated
    ): void {
        if ($hoursPerDay < 0.5) { // Minimal 30 menit
            return;
        }

        $dayStartMinute = (int)$startTime->format('H') * 60 + (int)$startTime->format('i');
        $dayEndMinute = (int)$endTime->format('H') * 60 + (int)$endTime->format('i');

        // Parse break times
        $breakStartMinute = null;
        $breakEndMinute = null;
        if ($generator->break_start_time && $generator->break_end_time) {
            $breakStartTime = Carbon::createFromFormat('H:i', $generator->break_start_time);
            $breakEndTime = Carbon::createFromFormat('H:i', $generator->break_end_time);
            $breakStartMinute = (int)$breakStartTime->format('H') * 60 + (int)$breakStartTime->format('i');
            $breakEndMinute = (int)$breakEndTime->format('H') * 60 + (int)$breakEndTime->format('i');
        }

        $minutesToday = (int)round($hoursPerDay * 60);

        // Tentukan slot yang tersedia (pagi dan siang)
        $slots = [];

        // Slot pagi: dari jam awal sampai jam istirahat mulai
        if ($breakStartMinute !== null) {
            $paginMinutes = $breakStartMinute - $dayStartMinute;
            if ($paginMinutes > 5) {
                $slots[] = [
                    'name' => 'pagi',
                    'start' => $dayStartMinute,
                    'end' => $breakStartMinute,
                    'available' => $paginMinutes
                ];
            }
        } else {
            // Tidak ada break, gunakan seluruh waktu kerja
            $slots[] = [
                'name' => 'full',
                'start' => $dayStartMinute,
                'end' => $dayEndMinute,
                'available' => $dayEndMinute - $dayStartMinute
            ];
        }

        // Slot siang: dari jam istirahat selesai sampai jam akhir kerja
        if ($breakEndMinute !== null && $breakEndMinute < $dayEndMinute) {
            $siangMinutes = $dayEndMinute - $breakEndMinute;
            if ($siangMinutes > 5) {
                $slots[] = [
                    'name' => 'siang',
                    'start' => $breakEndMinute,
                    'end' => $dayEndMinute,
                    'available' => $siangMinutes
                ];
            }
        }

        if (empty($slots)) {
            return;
        }

        // Strategy: Distribusikan jam ke slot pagi dan/atau siang
        // Tujuan: Gunakan sebanyak mungkin dari available hours dengan preferensi pagi
        $remainingMinutes = $minutesToday;

        // Coba slot pagi terlebih dahulu - ambil sebanyak mungkin tapi reserve untuk siang jika butuh
        if (count($slots) >= 1 && $remainingMinutes > 0) {
            // Jika ada 2 slots (pagi dan siang), bagi lebih fair
            if (count($slots) >= 2) {
                // Ada siang juga, maka bagi: pagi ambil 50-80%, siang ambil sisanya
                $pagiMinutes = min($remainingMinutes, (int)($slots[0]['available'] * 0.7) - 5);
            } else {
                // Hanya pagi, ambil semua
                $pagiMinutes = min($remainingMinutes, $slots[0]['available'] - 5);
            }

            if ($pagiMinutes >= 30) {
                $schedule = $this->tryFitScheduleIntoSlot(
                    $slots[0],
                    (int)$pagiMinutes,
                    $date,
                    $resource,
                    $organization,
                    $generator,
                    $errors
                );

                if ($schedule) {
                    $schedulesCreated++;
                    $remainingMinutes -= (int)$pagiMinutes;
                }
            }
        }

        // Jika masih ada sisa jam, gunakan slot siang
        if ($remainingMinutes > 0 && count($slots) > 1) {
            $siangMinutes = min($remainingMinutes, $slots[1]['available'] - 5);
            if ($siangMinutes >= 30) {
                $schedule = $this->tryFitScheduleIntoSlot(
                    $slots[1],
                    (int)$siangMinutes,
                    $date,
                    $resource,
                    $organization,
                    $generator,
                    $errors
                );

                if ($schedule) {
                    $schedulesCreated++;
                    $remainingMinutes -= (int)$siangMinutes;
                }
            }
        }
    }

    /**
     * Coba fit jadwal ke dalam slot tertentu
     */
    private function tryFitScheduleIntoSlot(
        array $slot,
        int $minutesNeeded,
        Carbon $date,
        Resource $resource,
        Organization $organization,
        ScheduleGenerator $generator,
        array &$errors
    ): bool {
        $slotAvailable = $slot['available'];

        // Jika jam yang dibutuhkan lebih besar dari slot, kurangi
        $minutesForSlot = min($minutesNeeded, $slotAvailable - 5);

        if ($minutesForSlot < 30) { // Minimal 30 menit
            return false;
        }

        // Cari random start time dalam slot
        $maxStartMinute = $slot['end'] - $minutesForSlot;
        if ($maxStartMinute < $slot['start']) {
            $maxStartMinute = $slot['start'];
        }

        // Pastikan range valid
        if ($maxStartMinute < $slot['start']) {
            return false;
        }

        $randomStartMinute = rand($slot['start'], $maxStartMinute);
        $randomEndMinute = min($randomStartMinute + $minutesForSlot, $slot['end']);

        // Adjust minutes if needed
        $actualMinutes = $randomEndMinute - $randomStartMinute;
        if ($actualMinutes < 30) {
            return false;
        }

        $scheduleStartTime = $this->minutesToTimeString($randomStartMinute);
        $scheduleEndTime = $this->minutesToTimeString($randomEndMinute);
        $hoursForSchedule = round($actualMinutes / 60, 2);

        // Cek conflict dengan jadwal yang sudah ada
        $conflict = Schedule::where('resource_id', $resource->id)
            ->whereDate('start_time', $date->toDateString())
            ->where(function ($query) use ($date, $scheduleStartTime, $scheduleEndTime) {
                $startDateTime = $date->copy()->setTimeFromTimeString($scheduleStartTime);
                $endDateTime = $date->copy()->setTimeFromTimeString($scheduleEndTime);

                $query->whereBetween('start_time', [$startDateTime, $endDateTime])
                    ->orWhereBetween('end_time', [$startDateTime, $endDateTime])
                    ->orWhere(function ($q) use ($startDateTime, $endDateTime) {
                        $q->where('start_time', '<=', $startDateTime)
                            ->where('end_time', '>=', $endDateTime);
                    });
            })
            ->exists();

        if ($conflict) {
            $errors[] = "Resource {$resource->name} bentrok pada {$date->format('Y-m-d')} {$scheduleStartTime}";
            return false;
        }

        // Buat jadwal
        try {
            $startDateTime = $date->copy()->setTimeFromTimeString($scheduleStartTime);
            $endDateTime = $date->copy()->setTimeFromTimeString($scheduleEndTime);

            Schedule::create([
                'organization_id' => $organization->id,
                'department_id' => $resource->department_id,
                'resource_id' => $resource->id,
                'title' => "{$generator->name} - {$resource->name}",
                'description' => "Auto-generated dari {$generator->name}",
                'start_time' => $startDateTime,
                'end_time' => $endDateTime,
                'day_of_week' => $date->format('l'),
                'duration_hours' => $hoursForSchedule,
                'status' => 'scheduled'
            ]);

            return true;
        } catch (\Exception $e) {
            $errors[] = "Error membuat jadwal untuk {$resource->name} pada {$date->format('Y-m-d')}: {$e->getMessage()}";
            return false;
        }
    }

    /**
     * Convert minutes since midnight to time string (HH:i)
     */
    private function minutesToTimeString(int $minutes): string
    {
        $hours = intdiv($minutes, 60);
        $mins = $minutes % 60;
        return sprintf('%02d:%02d', $hours, $mins);
    }

    /**
     * Hapus jadwal yang di-generate dari schedule generator tertentu
     */
    public function deleteGeneratedSchedules(ScheduleGenerator $generator): array
    {
        try {
            $schedulesDeleted = Schedule::where('description', 'like', "%Auto-generated dari {$generator->name}%")
                ->delete();

            return [
                'success' => true,
                'message' => "Jadwal berhasil dihapus: {$schedulesDeleted} jadwal",
                'schedules_deleted' => $schedulesDeleted
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
                'schedules_deleted' => 0
            ];
        }
    }
}
