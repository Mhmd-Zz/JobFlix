<?php

define("MB", 1048576);

function filterRequest($requestname)
{
    return  htmlspecialchars(strip_tags($_POST[$requestname]));
}

function getAllData($table, $where , $values = null)
{
    global $con;
    $data = array();
    $stmt = $con->prepare("SELECT  * FROM $table WHERE  $where ");
    $stmt->execute($values);
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $count  = $stmt->rowCount();
    if ($count > 0){
        echo json_encode(array("status" => "success", "data" => $data));
    } else {
        echo json_encode(array("status" => "failure"));
    }
    return $count;
}

function getData($table, $where , $values = null)
{
    global $con;
    $data = array();
    $stmt = $con->prepare("SELECT  * FROM $table WHERE  $where ");
    $stmt->execute($values);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    $count  = $stmt->rowCount();
    if ($count > 0){
        echo json_encode(array("status" => "success", "data" => $data));
    } else {
        echo json_encode(array("status" => "failure"));
    }
    return $count;
}

function insertData($table, $data, $json = true)// $json = true -> json يعني بدي ترجع قيمة 
{
    global $con;

    //loops through $data and creates placeholders like (:name , :age),  => $ins
    //gets field names like (name,age),  => $fields
    //builds the sql query dynamically,  => $sql
    foreach ($data as $field => $v)
        $ins[] = ':' . $field;
    $ins = implode(',', $ins);
    $fields = implode(',', array_keys($data));
    $sql = "INSERT INTO $table ($fields) VALUES ($ins)";



    $stmt = $con->prepare($sql);//prepare the sql query for execution 

    foreach ($data as $f => $v) { 
        $stmt->bindValue(':' . $f, $v);// replace placeholders ($ins) with actual values from $data , example :name -> mohammed , :age -> 22
    }
    $stmt->execute(); // executes the query
    $count = $stmt->rowCount();// holds how many rows were inserted (normally 1 if successful)
    if ($json == true) {
    if ($count > 0) {
        echo json_encode(array("status" => "success"));
    } else {
        echo json_encode(array("status" => "failure"));
    }
    } 
    return $count;
}


function updateData($table, $data, $where, $json = true)
{
    global $con;
    $cols = array();
    $vals = array();

    foreach ($data as $key => $val) {
        $vals[] = "$val";
        $cols[] = "`$key` =  ? ";
    }
    $sql = "UPDATE $table SET " . implode(', ', $cols) . " WHERE $where";

    $stmt = $con->prepare($sql);
    $stmt->execute($vals);
    $count = $stmt->rowCount();
    if ($json == true) {
    if ($count > 0) {
        echo json_encode(array("status" => "success"));
    } else {
        echo json_encode(array("status" => "failure"));
    }
    }
    return $count;
}

function deleteData($table, $where, $json = true)
{
    global $con;
    $stmt = $con->prepare("DELETE FROM $table WHERE $where");
    $stmt->execute();
    $count = $stmt->rowCount();
    if ($json == true) {
        if ($count > 0) {
            echo json_encode(array("status" => "success"));
        } else {
            echo json_encode(array("status" => "failure"));
        }
    }
    return $count;
}

function imageUpload($imageRequest)
{
    global $msgError;

    $imagename  = rand(1000, 10000) . $_FILES[$imageRequest]['name'];
    $imagetmp   = $_FILES[$imageRequest]['tmp_name'];
    $imagesize  = $_FILES[$imageRequest]['size'];

    $allowExt   = array("jpg", "png", "gif", "jpeg");
    $ext        = strtolower(pathinfo($imagename, PATHINFO_EXTENSION));

    if (!empty($imagename) && !in_array($ext, $allowExt)) {
        $msgError = "EXT";
    }
    if ($imagesize > 2 * 1024 * 1024) { // 2 MB max
        $msgError = "size";
    }

    if (empty($msgError)) {
        // ✅ Use absolute path inside your project
        $uploadDir = __DIR__."/upload/";
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true); // auto create if missing
        }

        $uploadFile = $uploadDir . $imagename;

        if (move_uploaded_file($imagetmp, $uploadFile)) {
            return $imagename; // success
        } else {
            return "fail"; // couldn’t move file
        }
    } else {
        return "fail"; // invalid extension or size
    }
}

function uploadCV($inputName) {
    $allowedExt = ["pdf", "doc", "docx"];
    $cvFile = $_FILES[$inputName]["name"];
    $cvTmp  = $_FILES[$inputName]["tmp_name"];
    $cvSize = $_FILES[$inputName]["size"];

    $ext = strtolower(pathinfo($cvFile, PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExt)) {
        return "fail";
    }

    
    $newName = uniqid() . "." . $ext;
    $uploadDir = __DIR__ . "/uploadCV/";  
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    $uploadFile = $uploadDir . $newName;

    if (move_uploaded_file($cvTmp, $uploadFile)) {
        return $newName;
    } else {
        return "fail";
    }
}

function deleteFile($dir, $imagename)
{
    if (file_exists($dir . "/" . $imagename)) {
        unlink($dir . "/" . $imagename);
    }
}

function checkAuthenticate()
{
    if (isset($_SERVER['PHP_AUTH_USER'])  && isset($_SERVER['PHP_AUTH_PW'])) {
        if ($_SERVER['PHP_AUTH_USER'] != "wael" ||  $_SERVER['PHP_AUTH_PW'] != "wael12345") {
            header('WWW-Authenticate: Basic realm="My Realm"');
            header('HTTP/1.0 401 Unauthorized');
            echo 'Page Not Found';
            exit;
        }
    } else {
        exit;
    }
}

function failureJson($message = "none"){
    echo json_encode(array("status" => "failure" , "message" => $message));
}

function successJson(){
    echo json_encode(array("status" => "success"));
}

function sendMail($to,$title,$body){
        $header = "From : support@mohammed.com" . "\n" . "CC : alshaikh@gmail.com";
        mail($to,$title,$body,$header);
        echo "Success Send Mail";
}
?>