document.addEventListener('DOMContentLoaded', function() {
    const checkIn = document.getElementById('check_in');
    const checkOut = document.getElementById('check_out');
    const totalDaysSpan = document.getElementById('total-days');
    const totalPriceSpan = document.getElementById('total-price');
    
    const pricePerNight = parseFloat(document.getElementById('price-per-night').dataset.price);

    function calculateTotal() {
        const d1 = new Date(checkIn.value);
        const d2 = new Date(checkOut.value);

        if (checkIn.value && checkOut.value && d2 > d1) {
            const diffTime = Math.abs(d2 - d1);

            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)); 

            const total = diffDays * pricePerNight;

            totalDaysSpan.innerText = diffDays;
            totalPriceSpan.innerText = total.toLocaleString('ro-RO');
        } else {
            totalDaysSpan.innerText = "0";
            totalPriceSpan.innerText = "0";
        }
    }

    checkIn.addEventListener('change', function() {
        checkOut.min = checkIn.value;
        calculateTotal();
    });
    checkOut.addEventListener('change', calculateTotal);
});
