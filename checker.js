// The strength check runs entirely in the browser. The password is never sent anywhere.
(function () {
    'use strict';

    var slider = document.getElementById('length');
    var sliderValue = document.getElementById('length-value');
    slider.addEventListener('input', function () {
        sliderValue.value = slider.value;
    });

    var input = document.getElementById('password');
    var result = document.getElementById('result');
    // Rated by the worst case below, the fast hash at 10 billion guesses per second.
    // Each rating applies while the time to crack is under its limit in seconds.
    var ratings = [
        [0.0001, 'Very weak'],
        [1, 'Weak'],
        [3600, 'Fair'],
        [10 * 365 * 86400, 'Strong'],
        [Infinity, 'Very strong']
    ];
    var attacks = [
        ['offlineFastHashingXPerSecond', 'Leaked database, fast hash (e.g. MD5)'],
        ['offlineSlowHashingXPerSecond', 'Leaked database, slow hash (e.g. bcrypt)'],
        ['onlineNoThrottlingXPerSecond', 'Login form without rate limiting'],
        ['onlineThrottlingXPerHour', 'Login form with rate limiting']
    ];

    var leaked = JSON.parse(document.getElementById('leaked-passwords').textContent)
        .map(function (word) { return word.toLowerCase(); });
    var checker = null;
    var MAX_LENGTH = 256; // the estimator ignores anything after this

    function getChecker() {
        if (!checker) {
            var common = window.zxcvbnts['language-common'];
            var own = window.passwordDictionaries;
            checker = new window.zxcvbnts.core.ZxcvbnFactory({
                maxLength: MAX_LENGTH,
                translations: own.translations,
                graphs: common.adjacencyGraphs,
                dictionary: Object.assign({}, common.dictionary, own.dictionary, { 'leaked-passwords': leaked })
            });
        }
        return checker;
    }

    function add(parent, tag, text) {
        var element = document.createElement(tag);
        if (text) element.textContent = text;
        parent.appendChild(element);
        return element;
    }

    function rate(seconds) {
        return ratings.filter(function (rating) { return seconds < rating[0] || rating[0] === Infinity; })[0][1];
    }

    function check() {
        var password = input.value;
        result.textContent = '';
        if (!password) return;

        var outcome = getChecker().check(password);
        var isLeaked = leaked.indexOf(password.toLowerCase()) !== -1;

        add(add(result, 'p'), 'strong', 'Strength: ' + rate(isLeaked ? 0 : outcome.crackTimes.offlineFastHashingXPerSecond.seconds));

        if (password.length > MAX_LENGTH) {
            add(result, 'p', 'Only the first ' + MAX_LENGTH + ' characters were checked.');
        }

        var warning = isLeaked ? 'This password is on the list of leaked passwords.' : outcome.feedback.warning;
        if (warning) add(result, 'p', warning);

        var table = add(result, 'table');
        add(table, 'caption', 'Estimated time to crack');
        attacks.forEach(function (attack) {
            var row = add(table, 'tr');
            add(row, 'th', attack[1]).scope = 'row';
            add(row, 'td', outcome.crackTimes[attack[0]].display);
        });

        if (outcome.feedback.suggestions.length) {
            var list = add(result, 'ul');
            outcome.feedback.suggestions.forEach(function (text) { add(list, 'li', text); });
        }
    }

    var timer;
    input.addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(check, 200);
    });
    input.disabled = false;
})();
