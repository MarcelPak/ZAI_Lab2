<?php
namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Views\Twig;
use App\Models\ScheduleModel;
use PHPMailer\PHPMailer\PHPMailer;

class PageController {
    public function home(Request $request, Response $response): Response {
        $view = Twig::fromRequest($request);
        return $view->render($response, 'home.twig');
    }

    public function gallery(Request $request, Response $response): Response {
        $view = Twig::fromRequest($request);
        $files = array_diff(scandir(__DIR__ . '/../../public/media'), ['.', '..']);
        return $view->render($response, 'gallery.twig', ['images' => $files]);
    }

    public function uploadPhoto(Request $request, Response $response): Response {
        $uploadedFiles = $request->getUploadedFiles();
        if (!empty($uploadedFiles['photo']) && $uploadedFiles['photo']->getError() === UPLOAD_ERR_OK) {
            $photo = $uploadedFiles['photo'];
            $filename = basename($photo->getClientFilename());
            $photo->moveTo(__DIR__ . '/../../public/media/' . $filename);
        }
        return $response->withHeader('Location', '/galeria')->withStatus(302);
    }

    public function schedule(Request $request, Response $response): Response {
        $view = Twig::fromRequest($request);
        $params = $request->getQueryParams();

        $model = new ScheduleModel();
        $data = $model->getData();

        // Rzeczywisty dzień tygodnia (0=Pon ... 4=Pt) i aktualna godzina z systemu
        $realDay = (int)date('N') - 1;
        $now = date('H:i');
        $realLesson = 0;
        foreach ($data['hours'] as $nr => $range) {
            [$start, $end] = explode(' - ', $range);
            if ($now >= $start && $now <= $end) {
                $realLesson = $nr;
                break;
            }
        }

        $config = [
            'show_hours'     => ($params['hours'] ?? '1') === '1',
            'show_nr'        => ($params['nr'] ?? '1') === '1',
            'transposed'     => ($params['transposed'] ?? '0') === '1',
            'current_day'    => isset($params['day']) ? (int)$params['day'] : $realDay,
            'current_lesson' => isset($params['lesson']) ? (int)$params['lesson'] : $realLesson
        ];

        return $view->render($response, 'schedule.twig', array_merge($data, ['config' => $config]));
    }

    public function contact(Request $request, Response $response): Response {
        $view = Twig::fromRequest($request);
        return $view->render($response, 'contact.twig', ['status' => null]);
    }

    public function sendMail(Request $request, Response $response): Response {
        $view = Twig::fromRequest($request);
        $data = (array)$request->getParsedBody();

        $mail = new PHPMailer(true);
        $mail->CharSet = 'UTF-8';
        $mail->setFrom('student@ajp.edu.pl', 'System ZAI');
        $mail->addAddress($data['email'] ?? 'test@example.com');
        $mail->Subject = $data['subject'] ?? 'Wiadomość z formularza';
        $mail->Body = $data['message'] ?? '';

        return $view->render($response, 'contact.twig', [
            'status' => 'Obiekt PHPMailer przygotowany poprawnie dla: ' . htmlspecialchars($data['email'] ?? '')
        ]);
    }

    public function uiTemplates(Request $request, Response $response): Response {
        $view = Twig::fromRequest($request);

        $dirPath = realpath(__DIR__ . '/../../public/media');
        $items = [];
        $dirCount = 0;
        $fileCount = 0;

        foreach (array_diff(scandir($dirPath), ['.', '..']) as $entry) {
            $fullPath = $dirPath . DIRECTORY_SEPARATOR . $entry;
            $isDir = is_dir($fullPath);
            $isDir ? $dirCount++ : $fileCount++;

            $items[] = [
                'name' => $entry,
                'is_dir' => $isDir,
                'size' => $isDir ? '-' : filesize($fullPath) . ' B',
                'type' => $isDir ? 'Katalog' : pathinfo($fullPath, PATHINFO_EXTENSION),
                'read' => is_readable($fullPath),
                'write' => is_writable($fullPath),
                'exec' => is_executable($fullPath),
            ];
        }

        return $view->render($response, 'ui_showcase.twig', [
            'user' => ['logged_in' => true, 'username' => 'jkowalski'],
            'event_mail' => [
                'event_name' => 'Obrona Projektu ZAI',
                'event_date' => '2026-12-15 10:00',
                'event_place' => 'Aula AJP, Gorzów Wlkp.',
                'first_name' => 'Jan',
                'last_name' => 'Kowalski'
            ],
            'access_mail' => [
                'resource' => 'Repozytorium materiałów laboratoryjnych',
                'link' => 'https://ajp.edu.pl/dostep/token-987654',
                'first_name' => 'Anna',
                'last_name' => 'Nowak'
            ],
            'directory' => [
                'path' => $dirPath,
                'dir_count' => $dirCount,
                'file_count' => $fileCount,
                'items' => $items
            ]
        ]);
    }
}
