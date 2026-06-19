<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div>
        <?php

            // รับข้อมูล 
           // $student_name = $_POST["student_name"];
            // $num1 = $_POST ["num1"];
            // $num2 = $_POST ["num2"];

          //เรียกใช้งานตัวแปร
            // echo "ชื่อนักศึกษา : " . $student_name . "<br>";
          // echo "คะแนนช่อง 1 : " . $num1 . "<br>";
          // echo "คะแนนช่อง 2 : " . $num2 . "<br>";

            // $total = $num1 + $num2;
            // echo "คะแนนรวม : " . $total . "<br>";

            $num3 = $_POST["num3"];

            echo "จากสูตร : เส้นรอบวง = 2 x 3.14 x " . $num3 . "<br>" ;

            $result = 2 * 3.14 * $num3;
            echo "ผลลัพธ์เท่ากับ : " . $result . "<br>";
        ?>

        <a href="index.php">กลับหน้าแรก</a> 

    </div>

    
</body>
</html>