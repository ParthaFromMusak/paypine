</div>
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

<script>
document.getElementById("shareImage").addEventListener("click", function () {
    const target = document.getElementById("payment-container");

    html2canvas(target).then(canvas => {
        canvas.toBlob(async function(blob) {
            const file = new File([blob], "payment.png", { type: "image/png" });

            if (navigator.canShare && navigator.canShare({ files: [file] })) {
                try {
                    await navigator.share({
                        files: [file],
                        title: 'Payment Details',
                        text: 'Here is the payment QR/details',
                    });
                } catch (error) {
                    alert("Error sharing: " + error);
                }
            } else {
                alert("Your device does not support image sharing.");
            }
        });
    });
});
</script>

</body>
</html>
