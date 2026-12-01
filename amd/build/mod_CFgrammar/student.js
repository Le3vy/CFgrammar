define('mod_cfgrammar/student', [], function() {

    function init(exerciseid) {
        const btn = document.getElementById('generate-word-btn');
        const output = document.getElementById('generated-word');

        if (!btn || !output) {
            console.error('Grammar UI elements missing.');
            return;
        }

        btn.addEventListener('click', () => {
            const url = M.cfg.wwwroot + '/mod/cfgrammar/generateCFG.php?exerciseid=' + exerciseid;

            fetch(url)
                .then(response => response.json())
                .then(data => {
                    output.innerHTML = data.word || 'No word generated.';
                })
                .catch(() => {
                    output.innerHTML = 'Error generating word.';
                });
        });
    }

    return { init: init };
});
