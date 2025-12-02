<!DOCTYPE html>
<html>

<head>
    <title>Checkout</title>
    <script src="https://js.stripe.com/v3/"></script>
</head>

<body>
    <button id="pagar">Pagar</button>

    <script>
        const stripe = Stripe("{{ env('STRIPE_KEY') }}");

        document.getElementById("pagar").addEventListener("click", async () => {
            const res = await fetch("/checkout/session", {
                method: "POST",
                headers: { "Content-Type": "application/json" }
            });

            const { id } = await res.json();
            stripe.redirectToCheckout({ sessionId: id });
        });
    </script>
</body>

</html>