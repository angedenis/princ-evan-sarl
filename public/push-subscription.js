(function () {
    var panel = document.getElementById('web-push-activation');
    if (!panel) {
        return;
    }

    var message = document.getElementById('web-push-message');
    var enableButton = document.getElementById('web-push-enable');
    var dismissButton = document.getElementById('web-push-dismiss');

    function setMessage(text) {
        message.textContent = text;
    }

    function toApplicationServerKey(encodedKey) {
        var padding = '='.repeat((4 - (encodedKey.length % 4)) % 4);
        var base64 = (encodedKey + padding).replace(/-/g, '+').replace(/_/g, '/');
        var binary = window.atob(base64);
        var key = new Uint8Array(binary.length);

        for (var index = 0; index < binary.length; index++) {
            key[index] = binary.charCodeAt(index);
        }

        return key;
    }

    async function registerWorker() {
        return navigator.serviceWorker.register(panel.dataset.workerUrl);
    }

    async function saveSubscription(subscription) {
        var response = await fetch(panel.dataset.subscribeUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': panel.dataset.csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify(subscription.toJSON())
        });

        if (!response.ok) {
            throw new Error('Enregistrement de l’abonnement impossible.');
        }
    }

    async function syncExistingSubscription() {
        if (Notification.permission !== 'granted') {
            panel.hidden = false;
            if (Notification.permission === 'denied') {
                setMessage('Les notifications sont bloquées dans les paramètres de ce navigateur.');
                enableButton.disabled = true;
                enableButton.textContent = 'Notifications bloquées';
            }
            return;
        }

        enableButton.hidden = true;
        var subscription = null;

        try {
            var registration = await registerWorker();
            subscription = await registration.pushManager.getSubscription();
        } catch (error) {
            panel.hidden = false;
            enableButton.hidden = Boolean(subscription);
            setMessage('Impossible de vérifier l’abonnement push de ce navigateur.');
            return;
        }

        if (subscription) {
            panel.hidden = false;

            try {
                await saveSubscription(subscription);
                setMessage('Les notifications sont activées sur ce navigateur.');
            } catch (error) {
                setMessage('Les notifications sont actives, mais leur synchronisation avec le serveur a échoué.');
            }

            return;
        }

        enableButton.hidden = false;
        panel.hidden = false;
    }

    enableButton.addEventListener('click', async function () {
        enableButton.disabled = true;
        setMessage('Activation des notifications…');

        try {
            var permission = await Notification.requestPermission();
            if (permission !== 'granted') {
                setMessage('La permission de notification n’a pas été accordée.');
                enableButton.disabled = permission === 'denied';
                return;
            }

            var keyResponse = await fetch(panel.dataset.publicKeyUrl, {
                headers: { 'Accept': 'application/json' }
            });
            if (!keyResponse.ok) {
                throw new Error('Les notifications push ne sont pas configurées sur le serveur.');
            }

            var keyData = await keyResponse.json();
            var registration = await registerWorker();
            var subscription = await registration.pushManager.getSubscription();
            if (!subscription) {
                subscription = await registration.pushManager.subscribe({
                    userVisibleOnly: true,
                    applicationServerKey: toApplicationServerKey(keyData.publicKey)
                });
            }

            await saveSubscription(subscription);
            setMessage('Les notifications sont activées sur ce navigateur.');
            enableButton.hidden = true;
        } catch (error) {
            setMessage(error.message || 'Impossible d’activer les notifications.');
            enableButton.disabled = false;
        }
    });

    dismissButton.addEventListener('click', function () {
        panel.hidden = true;
    });

    if (!('serviceWorker' in navigator) || !('PushManager' in window) || !('Notification' in window)) {
        panel.hidden = false;
        setMessage('Ce navigateur ne prend pas en charge les notifications push. Essayez Chrome ou Edge à jour.');
        enableButton.disabled = true;
        enableButton.textContent = 'Notifications non prises en charge';
        return;
    }

    syncExistingSubscription().catch(function () {
        panel.hidden = false;
        setMessage('Impossible de vérifier l’abonnement push de ce navigateur.');
    });
})();
