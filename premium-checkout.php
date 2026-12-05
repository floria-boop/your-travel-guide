<?php
require_once 'classes/SessionManager.php';

$session = new SessionManager();
$session->checkLogin();

$userId = $session->getUserId();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Subscribe to Access the Tour Planner</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f0f2f5;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .container {
      background: #fff;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 5px 25px rgba(0, 0, 0, 0.1);
      text-align: center;
      width: 350px;
    }
    h2 {
      margin-bottom: 30px;
      color: #333;
    }
  </style>
</head>
<body>

<div class="container">
  <h2>Subscribe to Access the Tour Planner</h2>
  <div id="paypal-button-container"></div>
</div>

<script>
  const loggedInUserId = <?= $userId ?>;
</script>

<script src="https://www.paypal.com/sdk/js?client-id=AYobR86hoAbEn2cMxNYGjWHJfpJM2bgCkWYXAN8vVmgMAW4rvKURZCjulZxGnnPhwe0xrLfO55yH2WPK&vault=true&intent=subscription"></script>

<script>
paypal.Buttons({
    style: {
        shape: 'pill',
        color: 'gold',
        layout: 'vertical',
        label: 'subscribe'
    },
    createSubscription: function(data, actions) {
        return actions.subscription.create({
            plan_id: 'P-7RH90478FA503431RNBHR3BQ'
        });
    },
    onApprove: function(data, actions) {
    fetch('subscribed.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            subscriptionID: data.subscriptionID
        })
    })
    .then(res => res.text())
    .then(response => {
        console.log("Server response:", response);
        window.location.href = "tour-planner.php";
    })
    .catch(err => {
        alert("Failed to save subscription.");
        console.error(err);
    });
}

}).render('#paypal-button-container');
</script>

</body>
</html>
