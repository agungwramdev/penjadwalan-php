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
     * Setiap hari kerja, guru harus punya jadwal dari jam awal sampai jam akhir kerja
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
     * Schedule resource untuk 1 hari kerja dengan jam yang pasti
     * Pastikan jadwal dimulai dari jam awal kerja sampai jam akhir kerja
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
        if ($hoursPerDay <= 0.25) { // Toleransi pembulatan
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

        // Strategy: Distribusikan jam ke dalam beberapa slot dalam sehari
        // Slot 1: Pagi (awal kerja sampai break)
        // Slot 2: Siang (sesudah break sampai akhir kerja)

        $slots = [];

        // Slot pagi: dari jam awal sampai jam istirahat mulai
        if ($breakStartMinute !== null) {
            $paginMinutes = $breakStartMinute - $dayStartMinute;
            $slots[] = [
                'start' => $dayStartMinute,
                'end' => $breakStartMinute,
                'available' => $paginMinutes
            ];
        } else {
            // Tidak ada break, gunakan seluruh waktu kerja
            $slots[] = [
                'start' => $dayStartMinute,
                'end' => $dayEndMinute,
                'available' => $dayEndMinute - $dayStartMinute
            ];
        }

        // Slot siang: dari jam istirahat selesai sampai jam akhir kerja
        if ($breakEndMinute !== null && $breakEndMinute < $dayEndMinute) {
            $siangMinutes = $dayEndMinute - $breakEndMinute;
            $slots[] = [
                'start' => $breakEndMinute,
                'end' => $dayEndMinute,
                'available' => $siangMinutes
            ];
        }

        $remainingMinutes = $minutesToday;
        $schedulesForDay = [];

        // Distribusi jam ke slots yang tersedia
        foreach ($slots as $slot) {
            if ($remainingMinutes <= 0) {
                break;
            }

            $slotAvailable = $slot['available'];
            if ($slotAvailable <= 0) {
                continue;
            }

            // Ambil jam dari slot ini
            $minutesForThisSlot = min($remainingMinutes, $slotAvailable - 5); // Reserve 5 menit untuk safety
            if ($minutesForThisSlot < 5) {
                continue;
            }

            // Random start time dalam slot ini
            $maxStartInSlot = $slot['start'] + ($slotAvailable - $minutesForThisSlot);
            $randomStartMinute = rand($slot['start'], min($maxStartInSlot, $slot['end'] - 5));
            $randomEndMinute = $randomStartMinute + $minutesForThisSlot;

            // Pastikan tidak melampaui batas slot
            if ($randomEndMinute > $slot['end']) {
                $randomEndMinute = $slot['end'];
                $minutesForThisSlot = $randomEndMinute - $randomStartMinute;
            }

            if ($minutesForThisSlot < 5) {
                continue;
            }

            $hoursForThisSlot = $minutesForThisSlot / 60;

            // Convert ke time string
            $scheduleStartTime = $this->minutesToTimeString($randomStartMinute);
            $scheduleEndTime = $this->minutesToTimeString($randomEndMinute);

            $schedulesForDay[] = [
                'start_minute' => $randomStartMinute,
                'end_minute' => $randomEndMinute,
                'start_time' => $scheduleStartTime,
                'end_time' => $scheduleEndTime,
                'hours' => round($hoursForThisSlot, 2)
            ];

            $remainingMinutes -= $minutesForThisSlot;
        }

        // Jika masih ada sisa jam (misalnya kurang dari 5 menit), tambahkan ke slot terakhir
        if ($remainingMinutes > 0 && count($schedulesForDay) > 0) {
            $lastSchedule = &$schedulesForDay[count($schedulesForDay) - 1];
            $lastSchedule['end_minute'] += $remainingMinutes;
            $lastSchedule['end_time'] = $this->minutesToTimeString($lastSchedule['end_minute']);
            $lastSchedule['hours'] = round(($lastSchedule['end_minute'] - $lastSchedule['start_minute']) / 60, 2);
        }

        // Jika tidak ada jadwal sama sekali, buat minimal satu slot
        if (empty($schedulesForDay)) {
            // Cari slot terbesar
            $biggestSlot = null;
            $biggestSize = 0;
            foreach ($slots as $slot) {
                if ($slot['available'] > $biggestSize) {
                    $biggestSize = $slot['available'];
                    $biggestSlot = $slot;
                }
            }

            if ($biggestSlot && $biggestSize > 5) {
                $minutesForSlot = min($minutesToday, $biggestSize - 5);
                $randomStartMinute = rand($biggestSlot['start'], $biggestSlot['start'] + ($biggestSize - $minutesForSlot));
                $randomEndMinute = min($randomStartMinute + $minutesForSlot, $biggestSlot['end']);

                $schedulesForDay[] = [
                    'start_time' => $this->minutesToTimeString($randomStartMinute),
                    'end_time' => $this->minutesToTimeString($randomEndMinute),
                    'hours' => round(($randomEndMinute - $randomStartMinute) / 60, 2)
                ];
            }
        }

        // Buat jadwal di database
        foreach ($schedulesForDay as $schedule) {
            // Cek conflict
            $conflict = Schedule::where('resource_id', $resource->id)
                ->whereDate('start_time', $date->toDateString())
                ->where(function ($query) use ($date, $schedule) {
                    $startDateTime = $date->copy()->setTimeFromTimeString($schedule['start_time']);
                    $endDateTime = $date->copy()->setTimeFromTimeString($schedule['end_time']);

                    $query->whereBetween('start_time', [$startDateTime, $endDateTime])
                        ->orWhereBetween('end_time', [$startDateTime, $endDateTime]);
                })
                ->exists();

            if ($conflict) {
                $errors[] = "Resource {$resource->name} conflict pada {$date->format('Y-m-d')} {$schedule['start_time']}";
                continue;
            }

            // Buat jadwal
            try {
                $startDateTime = $date->copy()->setTimeFromTimeString($schedule['start_time']);
                $endDateTime = $date->copy()->setTimeFromTimeString($schedule['end_time']);

                Schedule::create([
                    'organization_id' => $organization->id,
                    'department_id' => $resource->department_id,
                    'resource_id' => $resource->id,
                    'title' => "{$generator->name} - {$resource->name}",
                    'description' => "Auto-generated dari {$generator->name}",
                    'start_time' => $startDateTime,
                    'end_time' => $endDateTime,
                    'day_of_week' => $date->format('l'),
                    'duration_hours' => $schedule['hours'],
                    'status' => 'scheduled'
                ]);

                $schedulesCreated++;
            } catch (\Exception $e) {
                $errors[] = "Error membuat jadwal untuk {$resource->name} pada {$date->format('Y-m-d')}: {$e->getMessage()}";
            }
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
