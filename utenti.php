<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");

$host = "localhost";
$db_name = "Web_utenti";
$username = "app_user";
$password = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $method = $_SERVER['REQUEST_METHOD'];

    switch ($method) {

        case 'GET':

            $query = "SELECT * FROM persona";
            $stmt = $conn->prepare($query);
            $stmt->execute();

            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($result);

        break;

        case 'POST':

            $data = json_decode(file_get_contents("php://input"));

            if (!empty($data->nome) && !empty($data->email)) {

                $query = "INSERT INTO persona (nome, email) VALUES (:nome, :email)";
                $stmt = $conn->prepare($query);

                $stmt->bindParam(':nome', $data->nome);
                $stmt->bindParam(':email', $data->email);

                $stmt->execute();

                echo json_encode(["message" => "Creato"]);

            } else {
                echo json_encode(["message" => "Dati mancanti"]);
            }

        break;

        case 'PUT':

            $data = json_decode(file_get_contents("php://input"));

            if (!empty($data->id) && !empty($data->nome) && !empty($data->email)) {

                $query = "UPDATE persona SET nome=:nome, email=:email WHERE id=:id";
                $stmt = $conn->prepare($query);

                $stmt->bindParam(':id', $data->id);
                $stmt->bindParam(':nome', $data->nome);
                $stmt->bindParam(':email', $data->email);

                $stmt->execute();

                echo json_encode(["message" => "Aggiornato"]);

            } else {
                echo json_encode(["message" => "Dati mancanti"]);
            }

        break;

        case 'DELETE':

            $data = json_decode(file_get_contents("php://input"));

            if (!empty($data->id)) {

                $query = "DELETE FROM persona WHERE id=:id";
                $stmt = $conn->prepare($query);

                $stmt->bindParam(':id', $data->id);
                $stmt->execute();

                echo json_encode(["message" => "Eliminato"]);

            } else {
                echo json_encode(["message" => "ID mancante"]);
            }

        break;

        default:
            echo json_encode(["message" => "Metodo non valido"]);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => $e->getMessage()]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => $e->getMessage()]);
}
?>