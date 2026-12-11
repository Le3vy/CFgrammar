define(
    'mod_cfgrammar/submission',
    [
        'core/ajax',
        'core/notification'
    ],
    function(
        Ajax,
        Notification
    ) {

        function collectAnswers() {

            const answers = {};

            document
                .querySelectorAll(
                    '.cfgrammar-exercise-box'
                )
                .forEach(function(box) {
                    
                    console.log(box);

                    const exerciseid =
                        box.dataset.exerciseid;

                    console.log(
                        box.dataset.exerciseid
                    );

                    const type =
                        box.dataset.cfgtype;

                    console.log(
                        box.dataset.cfgtype
                    );

                    if (type === 'cyk') {

                        answers[exerciseid] =
                            collectCYK(box);

                    } else {

                        answers[exerciseid] =
                            collectCFG(box);
                    }
                });

            return answers;
        }

        function collectCYK(box) {

            const result = {};

            box.querySelectorAll(
                '.cyk-cell'
            ).forEach(function(cell) {

                result[cell.name] =
                    cell.value;
            });

            return result;
        }

        function collectCFG(box) {

            const lhs =
                box.querySelectorAll(
                    'input[name="lhs[]"]'
                );

            const rhs =
                box.querySelectorAll(
                    'input[name="rhs[]"]'
                );

            const rules = [];

            lhs.forEach(function(item, i) {

                rules.push({
                    lhs: item.value,
                    rhs: rhs[i].value,
                });
            });

            return {
                rules: rules,
            };
        }

        function init(activityid) {
            console.log('submission.js loaded');

            const button =
                document.getElementById(
                    'cfgrammar-submit-all'
                );

            if (!button) {
                return;
            }

            button.addEventListener(
                'click',
                function() {

                    console.log('activityid', activityid);

                    const answers =
                        collectAnswers();

                    console.log('answers', answers);

                    Ajax.call([
                        {
                            methodname:
                                'mod_cfgrammar_submit_attempt',

                            args: {
                                activityid:
                                    activityid,

                                answersjson:
                                    JSON.stringify(
                                        answers
                                    )
                            }
                        }
                    ])[0]
                    .then(function(result) {

                        Notification.addNotification({
                            message:
                                'Successful attempt number: ' +
                                result.attemptnumber,
                            type:
                                'success'
                        });

                        return result;
                    })
                    .catch(function(error) {

                        Notification.addNotification({
                            type: 'error',
                            message:
                                error.message
                        });
                    })
                    .catch(
                        Notification.exception
                    );
                }
            );
        }

        return {
            init: init
        };
    }
);