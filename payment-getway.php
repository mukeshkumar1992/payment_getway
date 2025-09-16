<?php
    $mysqli = new mysqli("localhost","certshre_school_new","8hNl&#VXKB^h","certshre_school_news");
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pay Testing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="shortcut icon" href="images/favicon.png" type="image/png">
  </head>
  <body>
    
    <div class="container p-4">
        <div class="row">
            <?php 
                $sql = "select * from test_dlt";
                $result = mysqli_query($mysqli, $sql);
                    while ($data=mysqli_fetch_array($result))
                        {?>
                            <div class="col-lg-3">
                            <div class="card" style="width: 18rem;">
                                    <img src="<?php echo $data['image']?>" class="card-img-top" width="100%" alt="...">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo $data['name']?></h5>
                                    <p class="card-text">Rs<?php echo $data['price']?></p>
                                    <a href="javascript:void(0)" class="btn btn-primary buynow">Pay Now</a>
                                </div>
                            </div>
                            </div>
                <?php } ?>
        
    </div>
    </div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<!--<button id="rzp-button1">Pay</button>-->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    $(".buynow").click(function()
    {
        
    var options = {
    "key": "rzp_test_tCBELJnzUhndqS", // Enter the Key ID generated from the Dashboard
    "amount": "50000", // Amount is in currency subunits.
    
    "name": "SRS Global School", //your business name
    "description": "Test Transaction",
    "image": "https://example.com/your_logo",
    
    "handler": function (response){
        alert(response.razorpay_payment_id);
        alert(response.razorpay_order_id);
        alert(response.razorpay_signature)
    },
    "prefill": { //We recommend using the prefill parameter to auto-fill customer's contact information, especially their phone number
        "name": "<name>", //your customer's name
        "email": "<email>", 
        "contact": "<phone>"  //Provide the customer's phone number for better conversion rates 
    },
    "notes": {
        "address": "Razorpay Corporate Office"
    },
    "theme": {
        "color": "#3399cc"
    }
};
var rzp1 = new Razorpay(options);
    rzp1.open();
    e.preventDefault();
});
</script>
    
  </body>
</html>