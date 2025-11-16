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
     * Generate jadwal otomatis dengan randomisasi mingguan
     * Alokasi jam per minggu dengan distribusi random di hari-hari kerja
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

            // Loop per minggu
            $currentWeekStart = $startDate->copy()->startOfWeek();

            while ($currentWeekStart->lte($endDate)) {
                // Get work days dalam minggu ini
                $workDaysInWeek = [];
                for ($day = 0; $day < 7; $day++) {
                    $date = $currentWeekStart->copy()->addDays($day);
                    if ($date->gte($startDate) && $date->lte($endDate)) {
                        $dayName = $date->format('l');
                        if (in_array($dayName, $workDays)) {
                            $workDaysInWeek[] = $date->copy();
                        }
                    }
                }

                // Untuk setiap resource, alokasikan jam mingguan
                foreach ($assignedResources as $resourceData) {
                    $resourceId = $resourceData['resource_id'];
                    $hoursPerWeek = $resourceData['assignment_hours_per_week'] ?? $resourceData['assignment_hours_per_day'] ?? 0;

                    if ($hoursPerWeek <= 0 || empty($workDaysInWeek)) {
                        continue;
                    }

                    // Ambil resource
                    $resource = Resource::find($resourceId);
                    if (!$resource) {
                        $errors[] = "Resource ID {$resourceId} tidak ditemukan";
                        continue;
                    }

                    // Randomize jadwal dalam minggu ini
                    $this->scheduleResourceForWeek(
                        $resource,
                        $generator,
                        $organization,
                        $workDaysInWeek,
                        $hoursPerWeek,
                        $startTime,
                        $endTime,
                        $workingMinutesPerDay,
                        $errors,
                        $schedulesCreated
                    );
                }

                $currentWeekStart->addWeek();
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
     * Schedule resource untuk 1 minggu dengan randomisasi
     * Alokasikan jam ke hari-hari kerja secara random
     */
    private function scheduleResourceForWeek(
        Resource $resource,
        ScheduleGenerator $generator,
        Organization $organization,
        array $workDaysInWeek,
        float $hoursPerWeek,
        Carbon $startTime,
        Carbon $endTime,
        int $workingMinutesPerDay,
        array &$errors,
        int &$schedulesCreated
    ): void {
        if (empty($workDaysInWeek)) {
            return;
        }

        // Shuffle hari untuk randomisasi
        $shuffledDays = $workDaysInWeek;
        shuffle($shuffledDays);

        $remainingHours = $hoursPerWeek;
        $dayStartMinute = (int)$startTime->format('H') * 60 + (int)$startTime->format('i');
        $dayEndMinute = (int)$endTime->format('H') * 60 + (int)$endTime->format('i');
        $numWorkDays = count($shuffledDays);

        // Parse break times
        $breakStartMinute = null;
        $breakEndMinute = null;
        if ($generator->break_start_time && $generator->break_end_time) {
            $breakStartTime = Carbon::createFromFormat('H:i', $generator->break_start_time);
            $breakEndTime = Carbon::createFromFormat('H:i', $generator->break_end_time);
            $breakStartMinute = (int)$breakStartTime->format('H') * 60 + (int)$breakStartTime->format('i');
            $breakEndMinute = (int)$breakEndTime->format('H') * 60 + (int)$breakEndTime->format('i');
        }

        foreach ($shuffledDays as $index => $date) {
            if ($remainingHours <= 0.25) { // Toleransi pembulatan
                break;
            }

            // Tentukan berapa jam untuk hari ini
            // Rata-rata jam untuk sisa hari
            $daysRemaining = $numWorkDays - $index;
            $avgHoursPerDay = $remainingHours / $daysRemaining;

            // Ambil jam hari ini: bisa dari 0.5 sampai 4 jam (atau lebih kecil jika sisa sedikit)
            $hoursToday = min($avgHoursPerDay, 4, $remainingHours);
            $hoursToday = max($hoursToday, 0.5); // Minimal 30 menit

            if ($hoursToday < 0.5) {
                continue; // Skip jika kurang dari 30 menit
            }

            $minutesToday = (int)round($hoursToday * 60);

            // Random start time dalam jam kerja, hindari break time
            $maxStartMinute = $dayEndMinute - $minutesToday;
            if ($maxStartMinute < $dayStartMinute) {
                $maxStartMinute = $dayStartMinute;
            }

            // Jika ada break time, hindari scheduling di break time
            $validStartTimes = [];
            for ($minute = $dayStartMinute; $minute <= $maxStartMinute; $minute++) {
                $potentialEndMinute = $minute + $minutesToday;

                // Cek apakah overlaps dengan break time
                $overlapsBreak = false;
                if ($breakStartMinute !== null && $breakEndMinute !== null) {
                    // Jadwal berada sepenuhnya sebelum break
                    $beforeBreak = $potentialEndMinute <= $breakStartMinute;
                    // Jadwal berada sepenuhnya sesudah break
                    $afterBreak = $minute >= $breakEndMinute;
                    $overlapsBreak = !($beforeBreak || $afterBreak);
                }

                if (!$overlapsBreak) {
                    $validStartTimes[] = $minute;
                }
            }

            // Pilih random start time dari valid times
            if (empty($validStartTimes)) {
                // Jika tidak ada valid time, skip hari ini
                continue;
            }

            $randomStartMinute = $validStartTimes[array_rand($validStartTimes)];
            $randomEndMinute = $randomStartMinute + $minutesToday;

            // Pastikan tidak melewati jam kerja
            if ($randomEndMinute > $dayEndMinute) {
                $randomEndMinute = $dayEndMinute;
                $minutesToday = $randomEndMinute - $randomStartMinute;
                $hoursToday = $minutesToday / 60;
            }

            $scheduleStartTime = Carbon::createFromFormat('H:i', $this->minutesToTimeString($randomStartMinute));
            $scheduleEndTime = Carbon::createFromFormat('H:i', $this->minutesToTimeString($randomEndMinute));

            // Cek konfllik dengan jadwal yang sudah ada
            $conflict = Schedule::where('resource_id', $resource->id)
                ->whereDate('start_time', $date->toDateString())
                ->where(function ($query) use ($date, $scheduleStartTime, $scheduleEndTime) {
                    $query->whereBetween('start_time', [
                        $date->copy()->setTimeFromTimeString($scheduleStartTime->format('H:i')),
                        $date->copy()->setTimeFromTimeString($scheduleEndTime->format('H:i'))
                    ])->orWhereBetween('end_time', [
                        $date->copy()->setTimeFromTimeString($scheduleStartTime->format('H:i')),
                        $date->copy()->setTimeFromTimeString($scheduleEndTime->format('H:i'))
                    ]);
                })
                ->exists();

            if ($conflict) {
                $errors[] = "Resource {$resource->name} conflict pada {$date->format('Y-m-d')} {$scheduleStartTime->format('H:i')}";
                continue;
            }

            // Buat jadwal
            try {
                $schedule = Schedule::create([
                    'organization_id' => $organization->id,
                    'department_id' => $resource->department_id,
                    'resource_id' => $resource->id,
                    'title' => "{$generator->name} - {$resource->name}",
                    'description' => "Auto-generated dari {$generator->name}",
                    'start_time' => $date->copy()->setTimeFromTimeString($scheduleStartTime->format('H:i')),
                    'end_time' => $date->copy()->setTimeFromTimeString($scheduleEndTime->format('H:i')),
                    'day_of_week' => $date->format('l'),
                    'duration_hours' => round($hoursToday, 2),
                    'status' => 'scheduled'
                ]);

                $schedulesCreated++;
                $remainingHours -= $hoursToday;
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
