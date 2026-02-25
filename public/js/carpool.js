document.addEventListener('DOMContentLoaded', () => {
    const distanceInput = document.getElementById('distance_km');
    const tollInput = document.getElementById('toll_cost');
    const seatsInput = document.getElementById('seats_total');
    const priceInput = document.getElementById('price_per_seat');
    const hint = document.getElementById('price_hint');

    if (!distanceInput || !tollInput || !seatsInput || !priceInput) return;

    const suggestPrice = () => {
        const distance = parseFloat(distanceInput.value || 0);
        const tolls = parseFloat(tollInput.value || 0);
        const seats = parseInt(seatsInput.value || 1, 10);

        if (!distance || !seats) {
            if (hint) hint.textContent = 'Tip: fill distance + tolls to get a suggested price.';
            return;
        }

        const estimatedTotalCost = (distance * 0.10) + tolls;
        const suggestedPerSeat = estimatedTotalCost / seats;

        if (!priceInput.value || document.activeElement !== priceInput) {
            priceInput.value = Math.max(0, suggestedPerSeat).toFixed(2);
        }

        if (hint) {
            hint.textContent = `Suggested price/seat ≈ ${suggestedPerSeat.toFixed(2)} (cost-sharing estimate).`;
        }
    };

    [distanceInput, tollInput, seatsInput].forEach((el) => {
        el.addEventListener('input', suggestPrice);
        el.addEventListener('change', suggestPrice);
    });

    suggestPrice();
});
