/**
 * Pricing estimate: a share of hotspot sales plus a flat fee per PPPoE client.
 */
const calculator = document.querySelector('[data-calculator]');

if (calculator) {
    const { percent, perClient, currency } = calculator.dataset;
    const sales = calculator.querySelector('[data-sales]');
    const clients = calculator.querySelector('[data-clients]');
    const number = (value) => Math.round(value).toLocaleString('en-KE');
    const money = (value) => `${currency} ${number(value)}`;
    const set = (name, text) => {
        calculator.querySelector(`[data-out="${name}"]`).textContent = text;
    };

    const update = () => {
        const hotspotFee = (Number(sales.value) * Number(percent)) / 100;
        const pppoeFee = Number(clients.value) * Number(perClient);

        set('sales', money(sales.value));
        set('clients', number(clients.value));
        set('hotspot-fee', money(hotspotFee));
        set('pppoe-fee', money(pppoeFee));
        set('total', money(hotspotFee + pppoeFee));
    };

    sales.addEventListener('input', update);
    clients.addEventListener('input', update);
    update();
}
