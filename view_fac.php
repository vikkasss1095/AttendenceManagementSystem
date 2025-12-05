<?php
include './Database/Controler.php';
include 'role.php';
$data = isset($_SESSION["vf"]) ? $_SESSION["vf"] : null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Faculty Details | SCSIT AMS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0d1117, #1a1f29);
            margin: 0;
            padding: 40px 0;
            color: #e0e0e0;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .details-container {
            width: 90%;
            max-width: 850px;
            background: #161b22;
            border-radius: 18px;
            padding: 35px 40px;
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.4);
            border-top: 5px solid #6a5acd;
            animation: fadeIn 0.8s ease;
            transition: all 0.4s ease;
        }

        h3 {
            text-align: center;
            font-size: 2rem;
            font-weight: 600;
            color: #ff7b00;
            margin-bottom: 30px;
            text-shadow: 0 0 10px rgba(255, 123, 0, 0.4);
        }

        i.fa-user {
            background: linear-gradient(135deg, #4f46e5, #6a5acd);
            color: white;
            padding: 12px;
            border-radius: 50%;
            margin-right: 10px;
            box-shadow: 0 0 10px rgba(106, 90, 205, 0.6);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #1e2530;
            border-radius: 12px;
            overflow: hidden;
        }

        thead td {
            padding: 14px 18px;
            font-weight: 500;
            border-bottom: 1px solid #2c3440;
            font-size: 15px;
        }

        td:first-child {
            color: #8b7dfc;
            width: 40%;
        }

        td:last-child {
            color: #f5f5f5;
        }

        tr:hover {
            background-color: #202634;
            transition: 0.3s ease;
        }

        .btn {
            border: none;
            padding: 10px 22px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 15px;
            transition: 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, #4f46e5, #6a5acd);
            color: white;
            box-shadow: 0 0 8px rgba(106, 90, 205, 0.5);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #6a5acd, #7b68ee);
            box-shadow: 0 0 15px rgba(123, 104, 238, 0.8);
            transform: scale(1.05);
        }

        form {
            margin-bottom: 20px;
            text-align: left;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(20px);}
            to {opacity: 1; transform: translateY(0);}
        }

        @media (max-width: 600px) {
            .details-container {
                padding: 25px;
            }

            table td {
                display: block;
                text-align: left;
                padding: 10px 12px;
            }

            td:first-child {
                color: #8b7dfc;
                width: 100%;
            }

            td:last-child {
                color: #fff;
                margin-bottom: 8px;
            }
        }
    </style>
</head>
<body>

<div class="details-container">

    <form method="post">
        <button type="submit" id="back9" name="back9" class="btn btn-primary">← Back</button>
    </form>

    <h3>
        <i class="fa fa-user"></i>
        <b>
        <?php
        if (!empty($data)) {
            $cnt = 0;
            foreach ($data as $d) {
                echo htmlspecialchars($d->fac_name);
                $cnt++;
                if ($cnt == 1) break;
            }
        } else {
            echo "Faculty Details Not Found";
        }
        ?>
        </b>
    </h3>

    <?php if (!empty($data)) { ?>
    <table>
        <thead>
        <tr>
            <td><b>Faculty Code :</b></td>
            <td><?= htmlspecialchars($data[0]->fac_id ?? 'N/A'); ?></td>
        </tr>

        <tr>
            <td><b>Email :</b></td>
            <td><?= htmlspecialchars($data[0]->email ?? 'N/A'); ?></td>
        </tr>

        <tr>
            <td><b>Contact No :</b></td>
            <td><?= htmlspecialchars($data[0]->contact ?? 'N/A'); ?></td>
        </tr>

        <tr>
            <td><b>Role :</b></td>
            <td>
                <?= ($data[0]->role == 1) ? "Admin" : "Faculty"; ?>
            </td>
        </tr>

        <tr>
            <td><b>Stream :</b></td>
            <td>
                <?php
                if ($data[0]->c_id == 0) echo "MSc (CA & IT)";
                elseif ($data[0]->c_id == 1) echo "MBA";
                else echo "MBA & MSc (CA & IT)";
                ?>
            </td>
        </tr>

        <tr>
            <td><b>Assigned Subjects :</b></td>
            <td>
                <?php
                $cnt = 0;
                foreach ($data as $d) {
                    $cnt++;
                    echo $cnt . ") " . htmlspecialchars($d->sub_name) . "<br>";
                }
                ?>
            </td>
        </tr>
        </thead>
    </table>
    <?php } ?>

</div>

<?php include 'footer.php'; ?>

</body>
</html>
