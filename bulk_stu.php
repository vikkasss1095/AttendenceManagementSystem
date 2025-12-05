<?php
include_once './Database/Controler.php';
include 'role.php';
?>

<script language="javascript" src="./assets/js/validation.js"></script>
<script language="javascript">
function validate_form(f1)
{
    if(isEmpty(f1.f.value,"the file"))
    {
        alert(errMsg);
        f1.f.focus();
        return (false);
    }
}
</script>

<?php
if($_SESSION["role"]==1)
{
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Bulk Student Upload | SCSIT AMS</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #0d1117, #1a1f29);
        margin: 0;
        padding: 40px 0;
        display: flex;
        justify-content: center;
        align-items: flex-start;
        color: #e0e0e0;
    }

    .upload-container {
        width: 90%;
        max-width: 600px;
        background: #161b22;
        border-radius: 16px;
        padding: 40px 35px;
        box-shadow: 0 12px 25px rgba(0,0,0,0.4);
        border-top: 5px solid #6a5acd;
        animation: fadeIn 0.8s ease;
        text-align: center;
    }

    h2 {
        font-size: 1.9rem;
        font-weight: 600;
        color: #ff7b00;
        text-shadow: 0 0 8px rgba(255, 123, 0, 0.4);
        margin-bottom: 25px;
    }

    form {
        display: flex;
        flex-direction: column;
        gap: 20px;
        align-items: center;
    }

    input[type="file"] {
        background: #1e2530;
        color: #e0e0e0;
        border: 2px dashed #6a5acd;
        border-radius: 10px;
        padding: 12px;
        width: 100%;
        cursor: pointer;
        transition: 0.3s ease;
    }

    input[type="file"]:hover {
        background: #202634;
        border-color: #7b68ee;
    }

    .btn {
        border: none;
        padding: 12px 25px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        font-size: 15px;
        transition: 0.3s ease;
    }

    .btn-primary {
        background: linear-gradient(135deg, #4f46e5, #6a5acd);
        color: white;
        box-shadow: 0 0 10px rgba(106, 90, 205, 0.6);
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #6a5acd, #7b68ee);
        box-shadow: 0 0 18px rgba(123, 104, 238, 0.8);
        transform: scale(1.05);
    }

    @keyframes fadeIn {
        from {opacity: 0; transform: translateY(20px);}
        to {opacity: 1; transform: translateY(0);}
    }

    @media (max-width: 600px) {
        .upload-container {
            padding: 25px;
        }

        input[type="file"] {
            font-size: 14px;
        }

        .btn {
            width: 100%;
        }
    }
</style>
</head>
<body>

<div class="upload-container">
    <h2><i class="fa fa-upload"></i> Bulk Student Upload</h2>

    <form method="post" onSubmit="return validate_form(this)">
        <input type="file" name="f" id="f">
        <button type="submit" name="bulk" id="bulk" value="Submit" class="btn btn-primary">
            <i class="fa fa-paper-plane"></i> Submit
        </button>
    </form>
</div>

</body>
</html>

<?php
}
else {
?>
<div class="row">
    <div class="col-md-12"></div>
    <img src="img/ad.jpg" alt="Access Denied" style="width:100%; height:auto; border-radius:10px;">
<?php
}
include 'footer.php';
?>
