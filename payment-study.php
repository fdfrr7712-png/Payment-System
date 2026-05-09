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
        // កែតម្រូវ៖ យក id ពី URL Query Parameter ព្រោះ JavaScript ផ្ញើមកតាម URL
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        
        $sql = "DELETE FROM paymentstudy WHERE studentID=:param1"; 
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":param1", $id, PDO::PARAM_INT);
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
            // កែតម្រូវ SQL៖ ដកសញ្ញាចុច (.) ចេញពី S.Date និង S.status
            $sql = "INSERT INTO paymentstudy(studentID, studentName, Grade, Class, Per, Price, Date, status)
                    VALUES(:param1, :param2, :param3, :param4, :param5, :param6, :param7, :param8)";

            $stmt = $pdo->prepare($sql);
            
            // ប្រើប្រាស់ Key ដែលផ្ញើមកពី JavaScript ឱ្យត្រូវគ្នា
            $stmt->bindParam(":param1", $inputData['studentId'], PDO::PARAM_STR);
            $stmt->bindParam(":param2", $inputData['studentName'], PDO::PARAM_STR);
            $stmt->bindParam(":param3", $inputData['studentGrade'], PDO::PARAM_STR);
            $stmt->bindParam(":param4", $inputData['studentClass'], PDO::PARAM_STR);
            $stmt->bindParam(":param5", $inputData['paymentYear'], PDO::PARAM_STR);
            $stmt->bindParam(":param6", $inputData['price'], PDO::PARAM_STR);
            $stmt->bindParam(":param7", $inputData['date'], PDO::PARAM_STR);
            $stmt->bindParam(":param8", $inputData['status'], PDO::PARAM_STR);
            $stmt->execute();

            // ទាញ Records ដែលបានបញ្ចូល Respond ទៅ Client វិញ
            $lastid = $pdo->lastInsertId();
            $sql = "SELECT * FROM paymentstudy WHERE studentID=:param1";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(":param1", $inputData['studentId'], PDO::PARAM_STR);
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

    // បន្ថែម Method PUT សម្រាប់ Edit ទិន្នន័យ
    if ($method == 'PUT') {
        $inputData = json_decode(file_get_contents('php://input'), true);
        
        if ($inputData) {
            // កែតម្រូវ SQL៖ ដកសញ្ញាចុច (.) ចេញពី S.Date និង S.status
            $sql = "UPDATE paymentstudy 
                    SET studentID=:param1, studentName=:param2, Grade=:param3, Class=:param4, Per=:param5, Price=:param6, Date=:param7, status=:param8 
                    WHERE id=:id"; 
            
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(":param1", $inputData['studentId'], PDO::PARAM_STR);
            $stmt->bindParam(":param2", $inputData['studentName'], PDO::PARAM_STR);
            $stmt->bindParam(":param3", $inputData['studentGrade'], PDO::PARAM_STR);
            $stmt->bindParam(":param4", $inputData['studentClass'], PDO::PARAM_STR);
            $stmt->bindParam(":param5", $inputData['paymentYear'], PDO::PARAM_STR);
            $stmt->bindParam(":param6", $inputData['price'], PDO::PARAM_STR);
            $stmt->bindParam(":param7", $inputData['date'], PDO::PARAM_STR);
            $stmt->bindParam(":param8", $inputData['status'], PDO::PARAM_STR);
            $stmt->bindParam(":id", $inputData['id'], PDO::PARAM_INT);
            $stmt->execute();
            
            echo json_encode([
                "success" => true,
                "message" => "កែប្រែទិន្នន័យជោគជ័យ!"
            ]);
        } else {
            echo json_encode([
                "success" => false,
                "message" => "ទិន្នន័យមិនត្រឹមត្រូវ!"
            ]);
        }
        exit;
    }

    if ($method == 'GET') {
        if (isset($_GET['id']) && $_GET['id'] != '') {
            $sql = "SELECT * FROM paymentstudy WHERE studentID=:param1";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(":param1", $_GET['id'], PDO::PARAM_INT);
            $stmt->execute();  
            $respond = $stmt->fetch(PDO::FETCH_ASSOC);
            echo json_encode(["success" => true, "data" => $respond]);
        } else {
            $sql = "SELECT * FROM paymentstudy";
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