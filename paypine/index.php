<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);



include "admin/db.php";

if (!isset($_GET['q'])) {
    die("Invalid request.");
}

$hashid = $_GET['q'];

$query = "SELECT p.*, 
                 b.brand_name, COALESCE(b.logo_url, '') AS brand_logo, COALESCE(b.upi_id, '') AS upi_id, COALESCE(b.company_name, '') AS company_name 
          FROM payments p 
          LEFT JOIN brands b ON p.brand_id = b.id 
          WHERE p.hashid = ?";


$stmt = $conn->prepare($query);
$stmt->bind_param("s", $hashid);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Payment link not found.");
}

$data = $result->fetch_assoc();
// Check if the payment link is older than 72 hours
$createdAt = new DateTime($data['created_at']);
$now = new DateTime();
$interval = $now->diff($createdAt);
$hoursElapsed = ($interval->days * 24) + $interval->h + ($interval->i / 60);

if ($hoursElapsed > 72) {
    header("Location: expire.php");
    exit;
}


if ($data['status'] == "0"){
    header("Location: https://example.com/myOtherPage.php");
}elseif ($data['status'] == "1"){
    echo "";
}elseif ($data['status'] == "2"){
    header("Location: https://example2.com/myOtherPage.php");
}
?>

<!DOCTYPE html>
<html>
    
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hello <?= $data['client_name'] ?> 
    
    </title>
    <meta name="description" content="Payable: <?= $data['total_amount'] ?> for <?= $data['service_description'] ?>">
    <meta content="<?= $data['brand_logo'] ?>" property="og:image">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<style>
@import url('https://fonts.googleapis.com/css2?family=Red+Hat+Display:wght@500;700;900&display=swap');
        :root {
            --pale-blue: hsl(225, 100%, 94%);
            --bright-blue: hsl(245, 75%, 52%);
            --very-pale-blue: hsl(225, 100%, 98%);
            --desaturated-blue: hsl(224, 23%, 55%);
            --dark-blue: hsl(223, 47%, 23%);
        }
        body {
            font-family: 'Red Hat Display', sans-serif;
            font-size: 16px;
            position: relative;
            width: 100%;
            /*height: 100vh;*/
            padding: 0px;
            margin: 0px;
            background: var(--pale-blue);
        }
        body::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            width: 100%;
            height: 100%;
            background: url(https://res.cloudinary.com/parthasaha/image/upload/v1739624322/paymentprocess/pattern-background-desktop.svg);
            background-repeat: no-repeat;
            background-size: contain;
            background-position: top;
            z-index: -1;
        }
        main {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: row;
            justify-content: center;
            align-items: center;
        }
        .card {
            width: 320px;
            min-height: 400px;
            margin: 60px auto;
            border-radius: 10px;
            background: white;
        }
        .card .card-header {
            width: 100%;
            height: 156px;
            border-radius: 10px 10px 0px 0px;
        }
        .card .card-header img {
            width: 100%;
            border-radius: 10px 10px 0px 0px;
        }
        .card .card-body {
            width: 100%;
            height: auto;
            padding: 25px;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .card .card-body .card-title {
            width: 100%;
            font-weight: 900;
            color: var(--dark-blue);
            text-align: center;
            padding: 15px;
            box-sizing: border-box;
        }
        .card .card-body .card-text {
            width: 100%;
            color: #000;
            background-color: #f5f7ff;
            padding: 15px 20px;
            border-radius: 10px 10px 0px 0px;
            box-sizing: border-box;
            height: 100px;
            transition: height 0.5s ease-in-out;
            overflow: hidden;
        }
        
        .expandbtn{
            border-width: 5px 0px 0px 0px;
            border-style: solid;
            border-color: #fff;
            background-color: #cad1ed;
            font-size: 18px;
            padding: 5px 10px;
            color: #1f2f56;
        }
        
        
        .card .card-body .card-plan {
            display: flex;
            flex-direction: row;
            align-items: center;
            column-gap: 15px;
            background: var(--very-pale-blue);
            border-radius: 10px;
            padding: 15px;
            box-sizing: border-box;
        }
        .card .card-body .card-plan .card-plan-img {
            flex-grow: 1;
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: center;
        }
        .card .card-body .card-plan .card-plan-text {
            flex-grow: 6;
            display: flex;
            flex-direction: column;
            row-gap: 4px;
        }
        .card .card-body .card-plan .card-plan-text .card-plan-title {
            color: var(--dark-blue);
            font-weight: 900;
            font-size: 14px;
        }
        .card .card-body .card-plan .card-plan-text .card-plan-price {
            color: var(--desaturated-blue);
            font-size: 14px;
        }
        .card .card-body .card-plan .card-plan-link {
            flex-grow: 1;
        }
        .card .card-body .card-plan .card-plan-link a {
            color: var(--bright-blue);
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
        }
        .card .card-body .card-plan .card-plan-link a:hover {
            color: #766cf1;
            text-decoration: none;;
        }
        .card .card-body .card-payment-button {
            padding: 25px 0px 15px;
            box-sizing: border-box;
        }
        .card .card-body .card-payment-button button {
            width: 100%;
            height: 50px;
            border: 0;
            background: var(--bright-blue);
            color: white;
            font-weight: 700;
            border-radius: 10px;
            box-shadow: 0px 10px 20px 0px hsl(245deg 75% 52% / 44%);
            cursor: pointer;
        }
        .card .card-body .card-payment-button button:hover {
            background: #766cf1;
        }
        .card .card-body .card-cancel-button {
            padding: 15px 0px;
            box-sizing: border-box;
        }
        .card .card-body .card-cancel-button button {
            width: 100%;
            border: 0;
            background: none;
            color: var(--desaturated-blue);
            font-weight: 900;
            text-align: center;
            cursor: pointer;
        }
        .card .card-body .card-cancel-button button:hover {
            color: var(--dark-blue);
        }
        
        .card-plan #timer{
            text-align: center;
            color: ;
        }
        

        @media (max-width: 375px) {
            body {
                height: auto;
            }
            body::before {
                content: "";
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                width: 100%;
                height: 100%;
                background: url(https://rvs-order-summary-component.netlify.app/images/pattern-background-mobile.svg);
                background-repeat: no-repeat;
                background-size: contain;
                background-position: top;
                z-index: -1;
            }
            
        }
        
        
        #alertcover{
            height: 100%;
            width: 100%;
            background-color: rgba(0,0,0,.7);
            position: fixed;
            z-index: 99;
            transition: .8s;
            display: none;
        }
        
        .card-timer{
            background-color: #51fca1;
            position: fixed;
            top: 0px;
            text-align: center; 
            font-weight: bold; 
            font-size: 20px; 
            color: #119129;
            width: 100%;
            height: 50px;
            padding: 10px;
            z-index: 99;
        }
        
        
        button.pmntbtn{
            position: fixed;
            bottom: 0px;
            left: 0px;
        }
</style>




<body>
    <center>
                    <div class="card-timer" id="timerwrapper">  <div id="timer" > 1:00</div></div>
                </center>
<main>
    
    
    <div id="alertcover">
        
        <center>
            <br><br><br>
            <h3 style="color: white;">Application Timed Out</h3>
            <br>
            <a class="btn btn-warning" href="https://pay.pinemedicare.com?q=<?php echo $data['hashid']; ?>">Reload the window</a>
        </center>
        
    </div>
    
    
        <div class="card" id="cardbody">
            
            
            
            <div class="card-header">
                <img src="https://res.cloudinary.com/parthasaha/image/upload/v1741636729/paymentprocess/handshake_1_1.gif" alt="">
            </div>
            <div class="card-body">
                <div class="card-title">Hello <?= $data['client_name'] ?> !</div>
                Here is the quotation for <?= $data['service_description']. "." ?> Kindly pay the same using any of your UPI apps.
                    
                <br><br>
                
                <div class="card-plan">
                    <div class="card-plan-img"><img src="https://res.cloudinary.com/parthasaha/image/upload/v1739619871/paymentprocess/bill.gif" alt="" style="height: 50px; border-radius: 50%"></div>
                    <div class="card-plan-text">
                        
                        <!-- <div style="text-decoration: line-through;">₹ <?= number_format($data['total_amount'], 2) ?>/- </div> -->
                        <div class="card-plan-price" style="font-size: 24px; font-weight: bold;">₹ <?= number_format($data['total_amount'], 2) ?>/-</div>
                    </div>
                    <!--<div class="card-plan-link"><a href="#!">Change</a></div>-->
                </div>
                <div class="card-payment-button">
                    <br>
                    <img src="https://res.cloudinary.com/parthasaha/image/upload/v1740595832/paymentprocess/IMA-Trivandrum-payments.png" style="width: 100%; margin-bottom: 20px; opacity: 0.4;">
                    
                     <center>
            <div id="qrcode"></div>
            
            
            
        </center>
                    
                    
                    <input type="hidden" id="amount" class="form-control mb-3" placeholder="Enter amount in ₹" value="<?= $data['total_amount'] ?>" disabled>

           

            








<?php
function isMobile() {
    return preg_match('/(android|iphone|ipod|blackberry|windows phone)/i', $_SERVER['HTTP_USER_AGENT']);
}
?>

<?php if (isMobile()): ?>
    <div id="mobileDiv">
        
        <button class="btn btn-success btn-block pmntbtn" style="border-radius: 0px;" onclick="payWithUPI()">Pay with UPI</button>
          
  </div>
<?php else: ?>
    <div id="desktopDiv">
        
       
        
    </div>
     <button class="btn btn-success btn-block pmntbtn" style="border-radius: 0px;" onclick="payWithUPI()">Pay with UPI</button>
<?php endif; ?>
                  
                    
                    
                    
                    
                    
                </div>
                <!--<div class="card-cancel-button">-->
                <!--    <button><a href="https://api.whatsapp.com/send?phone=919477335339">Need Help</a></button>-->
                <!--</div>-->
            </div>
        </div>
    </main>



<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    function payWithUPI() {
        let amount = document.getElementById("amount").value;
        if (!amount || amount <= 0) {
            alert("Please enter a valid amount");
            return;
        }


        let upiUrl = `upi://pay?pa=<?= $data['upi_id'] ?>&pn=<?= $data['company_name'] ?>&am=<?= $data['total_amount'] ?>&cu=INR&tn=<?= $data['hashid'] ?>`;

        window.location.href = upiUrl; // Redirects to UPI app
    }
</script>
<script>
  var qr = new QRCode(document.getElementById("qrcode"), {
      text: "upi://pay?pa=<?= $data['upi_id'] ?>&pn=<?= $data['company_name'] ?>&am=<?= $data['total_amount'] ?>&cu=INR&tn=<?= $data['hashid'] ?>",
    width: 128,
    height: 128
  });
</script>
<script>
        function startCountdown(durationInSeconds) {
            let time = durationInSeconds;
            let timerDisplay = document.getElementById("timer");

            let countdown = setInterval(function () {
                let minutes = Math.floor(time / 60);
                let seconds = time % 60;

                seconds = seconds < 10 ? "0" + seconds : seconds;

                timerDisplay.textContent = "Session expire after: " + minutes + ":" + seconds;
                
                let timediv = document.getElementById("timerwrapper");
                let alertdiv = document.getElementById("alertcover");
                let cardbody = document.getElementById("cardbody");
                
                if (time === 20) {
            timediv.style.color = "#f7b0b0";
            timediv.style.backgroundColor = "#ff5c5c";
        }
                
                
                if (time <= 0) {
                    clearInterval(countdown);
                    alertdiv.style.display = "block";
                    cardbody.style.filter = "blur(6px)";
                } else{
                    time--;
                }
            }, 1000);
        }

        // Start countdown (10 minutes)
        startCountdown(1 * 60);
    </script>
    
    <script>
                let isExpanded = false;

        function toggleDiv() {
            let div = document.getElementById("expandableDiv");
            let button = document.getElementById("toggleButton");

            if (isExpanded) {
                div.style.height = "100px";
                button.textContent = "Expand";
            } else {
                div.style.height = "200px";
                div.style.overflow = "scroll";
                button.textContent = "Collapse";
            }
            isExpanded = !isExpanded;
        }
    </script>
    
</body>

</html>
