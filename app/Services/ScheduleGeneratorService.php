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
     * Generate jadwal otomatis memastikan coverage dari jam awal sampai akhir
     * Setiap hari kerja, guru mendapat 1 jadwal besar (tidak ada bentrok)
     *
     * @param ScheduleGenerator $generator
     * @return array ['success' => bool, 'message' => string, 'schedules_created' => int]
     */
    public function generateSchedules(ScheduleGenerator $generator): array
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
            $workingMinutesPerDay = $endTime->diffInMinutes($startTime);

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

            // Untuk setiap resource, buat jadwal di setiap hari kerja
            foreach ($assignedResources as $resourceData) {
                $resourceId = $resourceData['resource_id'];
                $hoursPerWeek = $resourceData['assignment_hours_per_week'] ?? $resourceData['assignment_hours_per_day'] ?? 0;

                if ($hoursPerWeek <= 0) {
                    continue;
                }

                // Ambil resource
                $resource = Resource::find($resourceId);
                if (!$resource) {
                    $errors[] = "Resource ID {$resourceId} tidak ditemukan";
                    continue;
                }

                // Hitung jam per hari (asumsi 5 hari kerja per minggu)
                $hoursPerDay = $hoursPerWeek / 5;

                // Loop setiap hari kerja dalam periode
                $currentDate = $startDate->copy();
                while ($currentDate->lte($endDate)) {
                    if (in_array($currentDate->format('l'), $workDays)) {
                        // Generate jadwal untuk resource ini di hari ini
                        $this->scheduleResourceForDay(
                            $resource,
                            $generator,
                            $organization,
                            $currentDate->copy(),
                            $hoursPerDay,
                            $startTime,
                            $endTime,
                            $workingMinutesPerDay,
                            $errors,
                            $schedulesCreated
                        );
                    }
                    $currentDate->addDay();
                }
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
     * Schedule resource untuk 1 hari kerja
     * Buat 1 jadwal besar saja per hari, hindari bentrok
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

        // Coba masukkan jam ke dalam slot pagi (prefer pagi)
        $schedule = $this->tryFitScheduleIntoSlot(
            $slots[0], // Gunakan slot pertama (biasanya pagi atau full)
            $minutesToday,
            $date,
            $resource,
            $organization,
            $generator,
            $errors
        );

        if ($schedule) {
            $schedulesCreated++;
            return;
        }

        // Jika tidak fit di pagi, coba siang
        if (count($slots) > 1) {
            $schedule = $this->tryFitScheduleIntoSlot(
                $slots[1], // Slot kedua (siang)
                $minutesToday,
                $date,
                $resource,
                $organization,
                $generator,
                $errors
            );

            if ($schedule) {
                $schedulesCreated++;
                return;
            }
        }

        // Jika tetap tidak fit, coba split ke dua hari (tapi sesuaikan)
        // Untuk sekarang, skip jika tidak bisa fit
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
