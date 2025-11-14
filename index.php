<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS"); 
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With, X-API-Key");


if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}


spl_autoload_register(function ($class_name) {
    $file = str_replace('\\', '/', $class_name) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

use Config\Database;
use Config\Auth;
use Models\VacancyModel;

$database = new Database();
$db = $database->getConnection();

$auth = new Auth($db);


if (!$auth->authenticate()) {
    exit();
}

$method = $_SERVER['REQUEST_METHOD'];
$requestUri = explode('/', trim($_SERVER['REQUEST_URI'], '/'));
$apiIndex = array_search('api', $requestUri);

$entity = null;
$id = null;

if ($apiIndex !== false && isset($requestUri[$apiIndex + 1])) {
    $entity = $requestUri[$apiIndex + 1];
    if (isset($requestUri[$apiIndex + 2])) {
        if (is_numeric($requestUri[$apiIndex + 2])) {
            $id = (int)$requestUri[$apiIndex + 2];
        } else {
            http_response_code(400); 
            echo json_encode(["message" => "Invalid ID format. Must be an integer."]);
            exit();
        }
    }
}

if ($entity !== 'vacancies') {
    http_response_code(404);
    echo json_encode(["message" => "Resource not found. Only /api/vacancies is supported."]);
    exit();
}

$vacancy = new VacancyModel($db);

switch ($method) {
    case 'GET':
        if ($id) {
            $vacancy->id = $id;
            if ($vacancy->readOne()) {
                $vacancy_arr = [
                    "id" => $vacancy->id,
                    "title" => $vacancy->title,
                    "description" => $vacancy->description,
                    "requirements" => $vacancy->requirements,
                    "salary_range" => $vacancy->salary_range,
                    "created_at" => $vacancy->created_at,
                    "updated_at" => $vacancy->updated_at
                ];
                http_response_code(200);
                echo json_encode($vacancy_arr);
            } else {
                http_response_code(404);
                echo json_encode(["message" => "Vacancy not found."]);
            }
        } else {
            $vacancies = $vacancy->read();
            if (count($vacancies) > 0) {
                http_response_code(200);
                echo json_encode($vacancies);
            } else {
    
                http_response_code(200);
                echo json_encode([]); 
            }
        }
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"));

        if (!empty($data->title) && !empty($data->description) && !empty($data->requirements) && !empty($data->salary_range)) {
            $vacancy->title = $data->title;
            $vacancy->description = $data->description;
            $vacancy->requirements = $data->requirements;
            $vacancy->salary_range = $data->salary_range;

            if ($vacancy->create()) {
                http_response_code(201); 
                echo json_encode(["message" => "Vacancy was created."]);
            } else {
                http_response_code(503); 
                echo json_encode(["message" => "Unable to create vacancy."]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Unable to create vacancy. Data is incomplete."]);
        }
        break;

    case 'PUT':
        if (!$id) {
            http_response_code(400);
            echo json_encode(["message" => "Missing ID for update."]);
            exit();
        }

        $data = json_decode(file_get_contents("php://input"));

        if (!empty($data->title) && !empty($data->description) && !empty($data->requirements) && !empty($data->salary_range)) {
            $vacancy->id = $id;
            $vacancy->title = $data->title;
            $vacancy->description = $data->description;
            $vacancy->requirements = $data->requirements;
            $vacancy->salary_range = $data->salary_range;

            $existingVacancy = new VacancyModel($db);
            $existingVacancy->id = $id;
            if (!$existingVacancy->readOne()) {
                http_response_code(404);
                echo json_encode(["message" => "Vacancy not found for update."]);
                exit();
            }

            if ($vacancy->update()) {
                http_response_code(200); 
                echo json_encode(["message" => "Vacancy was updated."]);
            } else {
                http_response_code(503); 
                echo json_encode(["message" => "Unable to update vacancy."]);
            }
        } else {
            http_response_code(400); 
            echo json_encode(["message" => "Unable to update vacancy. Data is incomplete."]);
        }
        break;

    case 'DELETE':
        if (!$id) {
            http_response_code(400);
            echo json_encode(["message" => "Missing ID for delete."]);
            exit();
        }

        $vacancy->id = $id;

        $existingVacancy = new VacancyModel($db);
        $existingVacancy->id = $id;
        if (!$existingVacancy->readOne()) {
            http_response_code(404);
            echo json_encode(["message" => "Vacancy not found for deletion."]);
            exit();
        }

        if ($vacancy->delete()) {
            http_response_code(200); 
            echo json_encode(["message" => "Vacancy was deleted."]);
        } else {
            http_response_code(503); 
            echo json_encode(["message" => "Unable to delete vacancy."]);
        }
        break;

    default:
        http_response_code(405); 
        echo json_encode(["message" => "Method not allowed."]);
        break;
}
?>