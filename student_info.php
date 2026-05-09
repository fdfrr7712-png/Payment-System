<?php 
try {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
    header('Access-Control-Allow-Headers: X-Requested-With, Content-Type, Authorization');
    header('Content-Type: application/json');

    // ប្រសិនបើជា Request OPTIONS គឺបញ្ឈប់ត្រឹមនេះសិន
    if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
        exit;
    }

    // ហៅ File db.php ចូល
    include_once 'db.php';
    
    // ចាប់ Method ដែល Client Request មក
    $method = $_SERVER['REQUEST_METHOD'];
    
    // សរសេរ CRUD ត្រង់នេះ
    if ($method == 'DELETE') {
        parse_str(file_get_contents('php://input'), $post_input);
        $sql = "DELETE FROM studentinfo WHERE studentID=:param1";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":param1", $post_input['id'], PDO::PARAM_INT);
        $stmt->execute();
        $af = $stmt->rowCount();
        echo json_encode([
            "success" => true,
            "message" => "$af Row(s) deleted!"
        ]);
        exit;
    }

    if ($method == 'POST') {
        // អានទិន្នន័យ JSON ពី Request body របស់ JavaScript
        $inputData = json_decode(file_get_contents('php://input'), true);

        if ($inputData) {
            $sql = "INSERT INTO studentinfo(Studentname, studentGender, studentDob, studentPhone, studentAddress, studentClass, studentGrade)
                    VALUES(:param1, :param2, :param3, :param4, :param5, :param6, :param7)";

            $stmt = $pdo->prepare($sql);
            // ប្រើប្រាស់ key ដែលផ្ញើមកពី JavaScript (ដូចជា studentName, studentGender, ...)
            $stmt->bindParam(":param1", $inputData['studentName'], PDO::PARAM_STR);
            $stmt->bindParam(":param2", $inputData['studentGender'], PDO::PARAM_STR);
            $stmt->bindParam(":param3", $inputData['studentDob'], PDO::PARAM_STR);
            $stmt->bindParam(":param4", $inputData['studentPhone'], PDO::PARAM_STR);
            $stmt->bindParam(":param5", $inputData['studentAddress'], PDO::PARAM_STR);
            $stmt->bindParam(":param6", $inputData['studentClass'], PDO::PARAM_STR);
            $stmt->bindParam(":param7", $inputData['studentGrade'], PDO::PARAM_STR);
            $stmt->execute();

            // ទាញ Records ដែលបានបញ្ចូល Respond ទៅ Client វិញ
            $lastid = $pdo->lastInsertId();
            $sql = "SELECT * FROM studentinfo WHERE studentID=:param1";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(":param1", $lastid, PDO::PARAM_INT);
            $stmt->execute();
            $respond = $stmt->fetch(PDO::FETCH_ASSOC);

            echo json_encode([
                "success" => true,
                "message" => "ទិន្នន័យត្រូវបានបញ្ចូលទៅក្នុង Database ជោគជ័យ!",
                "data" => $respond
            ]);
        } else {
            echo json_encode([
                "success" => false,
                "message" => "មិនមានទិន្នន័យត្រូវបានផ្ញើមកទេ!"
            ]);
        }
        exit;
    }

    if ($method == 'GET') {
        if (isset($_GET['id']) && $_GET['id'] != '') {
            $sql = "SELECT * FROM studentinfo WHERE studentID=:param1";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(":param1", $_GET['id'], PDO::PARAM_INT);
            $stmt->execute();
            $respond = $stmt->fetch(PDO::FETCH_ASSOC);
            echo json_encode(["success" => true, "data" => $respond]);
        } else {
            $sql = "SELECT * FROM studentinfo";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
            $respond = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(["success" => true, "data" => $respond]);
        }
        exit;
    }

} catch (PDOException $e) {
    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}
?>