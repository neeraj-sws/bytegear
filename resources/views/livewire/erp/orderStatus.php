<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You</title>
    <link rel="stylesheet" href="styles.css">
    <style>
    body {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
    background-color: #f0f0f0;
}

.accept {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    background-color: #4CAF50;
    display: flex;
    justify-content: center;
    align-items: center;
    color: white;
    font-family: Arial, sans-serif;
    font-size: 24px;
    text-align: center;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}
.reject {
        width: 200px;
        height: 200px;
        border-radius: 50%;
        background-color: #f44336; /* Changed to red */
        display: flex;
        justify-content: center;
        align-items: center;
        color: white;
        font-family: Arial, sans-serif;
        font-size: 24px;
        text-align: center;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }
</style>
</head>
<body>
    <?php if($status == 'accept'){ ?>
    <div class="accept">
        <h1>Thank You</h1>
    </div>
    <?php }elseif($status == 'alredy-updated'){ ?>
        <div class="accepts">
        <h1>Already update status</h1>
    </div>
    <?php }else{ ?>
        <div class="reject">
        <h1>Reject</h1>
    </div>
  <?php   } ?>
</body>
</html>
