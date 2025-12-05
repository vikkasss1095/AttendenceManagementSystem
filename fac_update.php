<?php
include './Database/Controler.php';
include 'role.php';
$data = unserialize($_REQUEST["up"]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Faculty Update | SCSIT AMS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #0d1117;
            color: #fff;
            margin: 0;
            padding: 40px 0;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .update-container {
            width: 90%;
            max-width: 700px;
            background: #161b22;
            border-radius: 15px;
            padding: 35px 40px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.4);
            border-top: 5px solid #6a5acd;
            animation: fadeIn 1s ease;
        }

        h2 {
            text-align: center;
            color: #ff7b00;
            font-size: 1.9rem;
            font-weight: 600;
            margin-bottom: 25px;
            text-shadow: 0 0 8px rgba(255, 123, 0, 0.4);
        }

        form {
            width: 100%;
        }

        label {
            color: #e0e0e0;
            font-weight: 500;
            display: block;
            margin-bottom: 6px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        input, select {
            width: 100%;
            padding: 10px 14px;
            font-size: 15px;
            color: #fff;
            background: #1e2530;
            border: 1px solid #2c3440;
            border-radius: 10px;
            transition: 0.3s ease;
        }

        input:focus, select:focus {
            border-color: #6a5acd;
            box-shadow: 0 0 8px rgba(106, 90, 205, 0.6);
            outline: none;
        }

        .btn {
            border: none;
            padding: 12px 20px;
            font-size: 16px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, #4f46e5, #6a5acd);
            color: white;
            box-shadow: 0 0 10px rgba(106, 90, 205, 0.6);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #6a5acd, #7b68ee);
            box-shadow: 0 0 15px rgba(123, 104, 238, 0.8);
            transform: scale(1.03);
        }

        .btn-back {
            background: transparent;
            border: 2px solid #6a5acd;
            color: #6a5acd;
            margin-bottom: 15px;
        }

        .btn-back:hover {
            background: #6a5acd;
            color: white;
        }

        center button {
            width: 45%;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(20px);}
            to {opacity: 1; transform: translateY(0);}
        }

        @media (max-width: 600px) {
            .update-container {
                padding: 25px;
            }
            h2 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>

<div class="update-container">

    <form method="post">
        <button type="submit" id="back3" name="back3" class="btn btn-back">← Back</button>
    </form>

    <h2>Faculty Update</h2>

    <form method="post" role="form" enctype="multipart/form-data">
        <?php foreach ($data as $d) { ?>
            <div class="form-group">
                <label>Faculty Id:</label>
                <input class="form-control" id="fid" name="fid" value="<?php echo $d->fac_id; ?>"/>
            </div>
            <div class="form-group">
                <label>Faculty Name:</label>
                <input class="form-control" id="facnm" name="facnm" value="<?php echo $d->fac_name; ?>"/>
            </div>
            <div class="form-group">
                <label>Course:</label>
                <select class="form-control" id="cr" name="cr">
                    <option value="">Select Stream</option>
                    <?php if (isset($crs)) { foreach ($crs as $c) { ?>
                        <option value="<?php echo $c->c_id; ?>" <?php if ($c->c_id == $d->c_id) echo "selected"; ?>>
                            <?php echo $c->cname; ?>
                        </option>
                    <?php }} ?>
                </select>
            </div>

            <input type="hidden" id="ufcid" name="ufcid" value="<?php echo $d->ufac_id; ?>">

            <div class="form-group">
                <label>Email:</label>
                <input class="form-control" id="email" name="email" value="<?php echo $d->email; ?>"/>
            </div>

            <div class="form-group">
                <label>Password:</label>
                <input type="password" class="form-control" id="pwd" name="pwd" value="<?php echo $d->password; ?>"/>
            </div>

            <div class="form-group">
                <label>Role:</label>
                <select class="form-control" id="role" name="role">
                    <option>Select Role</option>
                    <option value="1" <?php if ($d->role == "1") echo "selected"; ?>>Admin</option>
                    <option value="2" <?php if ($d->role == "2") echo "selected"; ?>>Faculty</option>
                </select>
            </div>
        <?php } ?>

        <center>
            <button type="submit" id="fac_update" name="fac_update" value="Update" class="btn btn-primary">Update</button>
        </center>
    </form>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
