<!DOCTYPE html>
<html>
<head>
    <title>Subscribe to Access Tour Planner</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            background: #f4f6fc;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container {
            background: #fff;
            padding: 40px 30px;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 100%;
            max-width: 400px;
        }
        h2 {
            color: #2b2b2b;
            margin-bottom: 25px;
            font-size: 22px;
        }
        #paypal-button-container {
            margin-top: 20px;
        }
        .note {
            font-size: 13px;
            color: #666;
            margin-top: 18px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Subscribe to Access the Tour Planner</h2>
        <div id="paypal-button-container"></div>
        <p class="note">You'll be redirected after a successful payment.</p>
    </div>

    <!--<script src="https://www.paypal.com/sdk/js?client-id=AYobR86hoAbEn2cMxNYGjWHJfpJM2bgCkWYXAN8vVmgMAW4rvKURZCjulZxGnnPhwe0xrLfO55yH2WPK&vault=true&intent=subscription"></script>-->
    <script src="https://www.paypal.com/sdk/js?client-id=AYobR86hoAbEn2cMxNYGjWHJfpJM2bgCkWYXAN8vVmgMAW4rvKURZCjulZxGnnPhwe0xrLfO55yH2WPK&vault=true&intent=subscription&disable-funding=credit,card"></script>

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
                fetch('save-subscription.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ subscriptionID: data.subscriptionID })
                }).then(() => {
                    window.location.href = 'tour-planner.php';
                });
            }
        }).render('#paypal-button-container');
    </script>
</body>
</html>
