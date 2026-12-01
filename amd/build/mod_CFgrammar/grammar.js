define('mod_cfgrammar/grammar', [], function() {

    function init(rulecount) {
        const container = document.getElementById('grammar-rules-container');
        const template = document.getElementById('grammar-rule-template');

        if (!container || !template) {
            console.error('Grammar UI elements missing.');
            return;
        }

        function addRuleRow(lhs = '', rhs = '') {
            const clone = template.content.cloneNode(true);
            const row = clone.querySelector('.grammar-rule-row');
            container.appendChild(row);
        }

        for (let i = 0; i < rulecount; i++) {
            addRuleRow();
        }
    }

    return { init: init };
});
