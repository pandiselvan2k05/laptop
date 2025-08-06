document.addEventListener("DOMContentLoaded", function () {
    const paymentOptions = document.querySelectorAll('input[name="payment"]');
    const forms = {
        "credit-card": document.getElementById("credit-card-form"),
        "paypal": document.getElementById("paypal-form"),
        "bank-transfer": document.getElementById("bank-transfer-form")
    };

    function updateFormVisibility() {
        const selectedMethod = document.querySelector('input[name="payment"]:checked').value;

        Object.keys(forms).forEach(method => {
            forms[method].style.display = method === selectedMethod ? "block" : "none";
        });
    }

    paymentOptions.forEach(option => {
        option.addEventListener("change", updateFormVisibility);
    });

    updateFormVisibility(); // Ensure correct form is shown on load
});
document.addEventListener("DOMContentLoaded", function () {
    const paymentOptions = document.querySelectorAll('input[name="payment"]');
    const forms = {
        "credit-card": document.getElementById("credit-card-form"),
        "paypal": document.getElementById("paypal-form"),
        "bank-transfer": document.getElementById("bank-transfer-form")
    };
    const payButton = document.querySelector(".pay-btn");

    function updateFormVisibility() {
        const selectedMethod = document.querySelector('input[name="payment"]:checked').value;

        Object.keys(forms).forEach(method => {
            forms[method].style.display = method === selectedMethod ? "block" : "none";
        });
    }

    paymentOptions.forEach(option => {
        option.addEventListener("change", updateFormVisibility);
    });

    function validateCreditCard() {
        const cardNumber = document.querySelector('#credit-card-form input[placeholder="Card Number"]').value;
        const expiryDate = document.querySelector('#credit-card-form input[placeholder="Expiry Date"]').value;
        const cvv = document.querySelector('#credit-card-form input[placeholder="CVV"]').value;

        const cardRegex = /^\d{16}$/;
        const expiryRegex = /^(0[1-9]|1[0-2])\/\d{2}$/;
        const cvvRegex = /^\d{3,4}$/;

        if (!cardRegex.test(cardNumber)) {
            alert("Invalid Card Number! Enter 16 digits.");
            return false;
        }
        if (!expiryRegex.test(expiryDate)) {
            alert("Invalid Expiry Date! Format: MM/YY");
            return false;
        }
        if (!cvvRegex.test(cvv)) {
            alert("Invalid CVV! Enter 3 or 4 digits.");
            return false;
        }
        return true;
    }

    payButton.addEventListener("click", function () {
        const selectedMethod = document.querySelector('input[name="payment"]:checked').value;

        if (selectedMethod === "credit-card") {
            if (!validateCreditCard()) return;
        }

        alert(`Payment processing for ${selectedMethod}...`);
        // Here, you'd integrate a real payment API
    });

    updateFormVisibility();
});
if (window.paypal) {
    paypal.Buttons({
        createOrder: function (data, actions) {
            return actions.order.create({
                purchase_units: [{
                    amount: { value: "10.00" } // Set total amount
                }]
            });
        },
        onApprove: function (data, actions) {
            return actions.order.capture().then(function (details) {
                alert("Payment Successful! " + details.payer.name.given_name);
            });
        }
    }).render("#paypal-button-container");
}
const stripe = Stripe("YOUR_STRIPE_PUBLIC_KEY");
const payButton = document.querySelector(".pay-btn");

payButton.addEventListener("click", async function () {
    const selectedMethod = document.querySelector('input[name="payment"]:checked').value;

    if (selectedMethod === "credit-card" && !validateCreditCard()) return;

    if (selectedMethod === "credit-card") {
        const { error } = await stripe.redirectToCheckout({
            lineItems: [{ price: "YOUR_PRICE_ID", quantity: 1 }],
            mode: "payment",
            successUrl: "https://yourwebsite.com/success",
            cancelUrl: "https://yourwebsite.com/cancel"
        });

        if (error) alert(error.message);
    }
});
document.addEventListener("DOMContentLoaded", function () {
    const gpayButton = document.getElementById("gpay-link");

    gpayButton.addEventListener("click", function (event) {
        event.preventDefault();

        // Replace with your UPI ID
        const upiId = "merchant@upi";
        const amount = "10.00"; // Change amount dynamically if needed
        const gpayURL = `upi://pay?pa=${upiId}&pn=Merchant&mc=1234&tid=TXN123456&tr=TRX12345&tn=Payment&am=${amount}&cu=INR`;

        window.location.href = gpayURL;
    });
});
