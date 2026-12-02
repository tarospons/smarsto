/**
 * Smarsto — Kitchen Display System audio callout (Web Speech API).
 */
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('[data-call-queue]').forEach((button) => {
            button.addEventListener('click', () => {
                const queueNumber = button.dataset.callQueue;
                const customerName = button.dataset.customerName;

                if (!('speechSynthesis' in window)) {
                    alert(`Panggilan antrean nomor ${queueNumber} di Konter Utama Smarsto.`);

                    return;
                }

                window.speechSynthesis.cancel();
                const text = customerName
                    ? `Nomor antrean ${queueNumber}, atas nama ${customerName}, silakan ambil pesanan di konter utama Smarsto.`
                    : `Nomor antrean ${queueNumber}, silakan ambil pesanan di konter utama Smarsto.`;

                const utterance = new SpeechSynthesisUtterance(text);
                utterance.lang = 'id-ID';
                utterance.rate = 0.95;
                window.speechSynthesis.speak(utterance);
            });
        });
    });
})();
