
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Workshop#HTML-FORM</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * {
            font-family: 'Sarabun', sans-serif;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 30px 15px;
            background: linear-gradient(135deg, #eee7ff, #f8efff);
        }

        .form-container {
            background-color: white;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(65, 4, 195, 0.12);
            width: 550px;
            max-width: 100%;
        }

        h1 {
            text-align: center;
            color: #7041c5;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #999;
            margin-bottom: 25px;
        }

        td {
            padding: 10px !important;
            vertical-align: middle;
        }

        td:first-child {
            font-weight: 600;
            color: #555;
            white-space: nowrap;
        }

        input[type="text"],
        input[type="date"],
        input[type="file"],
        textarea,
        select {
            width: 100%;
            padding: 9px;
            border: 1px solid #ddd;
            border-radius: 8px;
            outline: none;
            box-sizing: border-box;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: #9875dc;
            box-shadow: 0 0 5px rgba(112, 65, 197, 0.2);
        }

        textarea {
            resize: vertical;
        }

        .gender-option {
            white-space: nowrap;
        }

        input[type="checkbox"],
        input[type="radio"] {
            accent-color: #7041c5;
        }

        .btn-reset {
            background-color: #e9e4f2;
            color: #604b83;
            border: none;
            padding: 9px 25px;
            border-radius: 8px;
        }

        .btn-submit {
            background-color: #7041c5;
            color: white;
            border: none;
            padding: 9px 25px;
            border-radius: 8px;
        }

        .btn-reset:hover {
            background-color: #d9cdea;
        }

        .btn-submit:hover {
            background-color: #542ca1;
            color: white;
        }

        @media (max-width: 480px) {
            .form-container {
                padding: 20px 12px;
            }

            h1 {
                font-size: 22px;
            }

            td {
                padding: 7px !important;
            }
        }
    </style>
</head>

<body>

    <div class="form-container">

        <form action="#" method="get">

            <h1>Workshop#HTML-FORM</h1>

            <table class="table table-borderless mb-0">

                <tbody>
                    <tr>
                        <td>ชื่อ</td>
                        <td>
                            <input type="text" name="fname" placeholder="กรอกชื่อ">
                        </td>
                    </tr>

                    <tr>
                        <td>สกุล</td>
                        <td>
                            <input type="text" name="lname" placeholder="กรอกนามสกุล">
                        </td>
                    </tr>

                    <tr>
                        <td>วัน/เดือน/ปีเกิด</td>
                        <td>
                            <input type="date" name="birthdate">
                        </td>
                    </tr>

                    <tr>
                        <td>อายุ</td>
                        <td>
                            <input type="text" name="age" placeholder="กรอกอายุ">
                        </td>
                    </tr>

                    <tr>
                        <td>เพศ</td>
                        <td>
                            <label class="gender-option">
                                <input type="radio" name="gender" value="male"> ชาย
                            </label>

                            <label class="gender-option ms-2">
                                <input type="radio" name="gender" value="female"> หญิง
                            </label>
                        </td>
                    </tr>

                    <tr>
                        <td>รูป</td>
                        <td>
                            <input type="file" name="photo">
                        </td>
                    </tr>

                    <tr>
                        <td>ที่อยู่</td>
                        <td>
                            <textarea name="address" rows="3" placeholder="กรอกที่อยู่"></textarea>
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
                            <input type="reset" value="Reset" class="btn-reset">
                        </td>

                        <td>
                            <input type="submit" value="Submit" class="btn-submit">
                        </td>
                    </tr>

                </tbody>
            </table>

        </form>

    </div>

</body>
</html>
