<!DOCTYPE html>
<html>

    <head>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
        <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
        <title>Workshop#HTML-FORM</title>
        <style>
            body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #f5f5f5;
        }

        table {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
        }

        td {
            padding: 8px;
        }

        h1 {
            text-align: center;
        }
    </style>
    </head>
    <body>
        <form action="#" method="get">
        <table>
            <thead>
                <tr>
                    <th colspan="2">
                            <h1>Workshop#HTML-FORM</h1>
                        </th>
                    </tr>
                </thead>

                <tr>
                    <td>
                        ชื่อ
                    </td>
                    <td>
                        <input type="text" name="fname" />
                    </td>
                </tr>
                <tr>
                    <td>
                        สกุล
                    </td>
                    <td>
                        <input type="text" name="lname" />
                    </td>
                </tr>
                <tr>
                    <td>
                        วัน/เดือน/ปีเกิด
                    </td>
                    <td>
                        <input type="date" name="birthdate" />
                    </td>
                </tr>
                <tr>
                    <td>
                        อายุ
                    </td>
                    <td>
                        <input type="text" name="age" />
                    </td>
                </tr>
                <tr>
                    <td>
                        เพศ
                    </td>
                    <td>
                        <input type="radio" name="gender" value="male" /> ชาย
                        <input type="radio" name="gender" value="female" /> หญิง
                    </td>
                </tr>
                <tr>
                    <td>
                        รูป
                    </td>
                    <td>
                        <input type="file" name="photo" />
                    </td>
                </tr>
                <tr>
                    <td>
                        ที่อยู่
                    </td>
                    <td>
                        <textarea name="address"></textarea>
                    </td>
                </tr>
                <tr>
                    <td>สีที่ชอบ</td>
                    <td>
                        <select name="color">
                            <option value="red">แดง</option>
                            <option value="blue">น้ำเงิน</option>
                            <option value="green">เขียว</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="checkbox" name="agree" required>
                        ยินยอมให้เก็บข้อมูล
                    </td>
                </tr>
                <tr>
                    <td>
                        <input type="reset" value="Reset">
                    </td>
                    <td>
                        <input type="submit" value="Submit">
                    </td>
                </tr>
            </tbody>
        </table>
    </body>
</html>
