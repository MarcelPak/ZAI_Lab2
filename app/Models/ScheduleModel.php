<?php
namespace App\Models;

class ScheduleModel {
    public function getData(): array {
        $headers = ['Poniedziałek', 'Wtorek', 'Środa', 'Czwartek', 'Piątek'];

        $hours = [
            1 => '08:00 - 09:30',
            2 => '09:45 - 11:15',
            3 => '11:30 - 13:00',
            4 => '13:15 - 14:45'
        ];

        $lessons = [
            1 => ['Zaawansowane Aplikacje Int.', 'Wolne', 'Bazy Danych', 'Wolne', 'Systemy Operacyjne'],
            2 => ['Sieci Komputerowe', 'Zaawansowane Aplikacje Int.', 'Wolne', 'Inżynieria Oprogramowania', 'Wolne'],
            3 => ['Wolne', 'Algorytmy', 'Seminarium', 'Sieci Komputerowe', 'WF'],
            4 => ['Programowanie Obiektowe', 'Wolne', 'Wolne', 'Bazy Danych', 'Wolne']
        ];

        return [
            'headers' => $headers,
            'hours' => $hours,
            'lessons' => $lessons
        ];
    }
}
