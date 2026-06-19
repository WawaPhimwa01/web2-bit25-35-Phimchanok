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

    <h1>งานที่1 พิมพ์ชนก อ่อนสุวรรณ์ เลขที่35</h1>
    <!-- action - ข้อมูลจะส่งไปที่ไหน / method - ข้อมูลจะส่งด้วยอะไร -->

    <!-- <form action="result.php" method="post"> 
        <label for="">ชื่อนักศึกษา</label>
        <input type="text" name="student_name"> <br>

        <label for="">คะแนนเก็บช่องที่1</label>
        <input type="number" name="num1"> <br>

        <label for="">คะแนนเก็บช่องที่2</label>
        <input type="number" name="num2">

        <button>คำนวณ</button>

    </form>  -->

    <form action="result.php" method="post">
        <label for="">คำนวณเส้นรอบวงกลม สูตร : เส้นรอบวง = 2 x 3.14 x รัศมีวงกลม </label> <br>
        <label for="">โปรดกรอกรัศมีวงกลม : </label>
        <input type="number" name="num3"> <br>

        <button>คำนวณ</button>
    </form>

    </div>
   

</body>
</html>