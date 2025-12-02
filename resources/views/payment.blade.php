<!DOCTYPE html>
<html>

<head>
    <script src="https://js.stripe.com/v3/"></script>
</head>

<body>

    <h1>Pagar</h1>

    <form id="payment-form">
        <div id="payment-element"></div>
        <button id="submit">Pagar</button>
        <div id="message"></div>
    </form>

    <script>
        const stripe = Stripe("{{ env('STRIPE_KEY') }}");

        const elements = stripe.elements({
            clientSecret: "{{ $clientSecret }}",
        });

        const paymentElement = elements.create("payment");
        paymentElement.mount("#payment-element");

        const form = document.getElementById("payment-form");

        form.addEventListener("submit", async (e) => {
            e.preventDefault();

            const { error } = await stripe.confirmPayment({
                elements,
                confirmParams: {
                    return_url: "{{ url('/success') }}",
                },
            });

            if (error) {
                document.getElementById("message").textContent = error.message;
            }
        });
    </script>

</body>

</html>