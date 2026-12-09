// Gallery page (bonus): like and comment WITHOUT reloading the page.
// If anything goes wrong, the form is simply sent the normal way (page reload).
// Only browser built-in features are used (no library).

// Send a form in the background, call onSuccess(data) with the JSON answer
function sendInBackground(form, onSuccess) {
    // FETCH(): BROWSER FUNCTION THAT SENDS AN HTTP REQUEST WITHOUT LEAVING THE PAGE
    // NEW FORMDATA(FORM): TAKES ALL FIELDS OF THE FORM (CSRF TOKEN INCLUDED)
    fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        credentials: 'same-origin',                 // send our session cookie
        headers: { 'X-Requested-With': 'fetch' }    // tells the server to answer in JSON
    })
        .then(function (response) {
            // RESPONSE.OK: TRUE IF THE SERVER ANSWERED 200-299
            if (!response.ok) {
                throw new Error('not ok');
            }
            // RESPONSE.JSON(): READS THE ANSWER AS JSON
            return response.json();
        })
        .then(onSuccess)
        .catch(function () {
            // Fallback: normal form (the server shows the error message)
            // FORM.SUBMIT(): SENDS THE FORM AND RELOADS THE PAGE
            form.submit();
        });
}

// One listener for all forms of the page
// ADDEVENTLISTENER('submit'): RUNS WHEN A FORM IS SENT
document.addEventListener('submit', function (event) {
    // EVENT.TARGET: THE FORM BEING SENT
    var form = event.target;

    // ===== Like / unlike =====
    // CLASSLIST.CONTAINS(): TRUE IF THE ELEMENT HAS THIS CSS CLASS
    if (form.classList.contains('like-form')) {
        // PREVENTDEFAULT(): STOPS THE NORMAL SENDING (NO PAGE RELOAD)
        event.preventDefault();

        sendInBackground(form, function (data) {
            // QUERYSELECTOR(): FINDS THE FIRST ELEMENT MATCHING A CSS SELECTOR
            var button = form.querySelector('.like-button');
            // CLASSLIST.TOGGLE(NAME, ON): ADDS THE CLASS IF ON IS TRUE, REMOVES IT OTHERWISE
            button.classList.toggle('liked', data.liked);
            // TEXTCONTENT: THE TEXT INSIDE AN ELEMENT
            form.querySelector('.like-count').textContent = data.count;
        });
    }

    // ===== New comment =====
    if (form.classList.contains('comment-form')) {
        event.preventDefault();

        sendInBackground(form, function (data) {
            // Build <li><strong>username</strong> comment</li>
            // CREATEELEMENT(): MAKES A NEW HTML ELEMENT
            var item = document.createElement('li');
            var name = document.createElement('strong');
            // TEXTCONTENT shows the text as-is: HTML inside a comment is NOT run (no XSS)
            name.textContent = data.username;
            item.appendChild(name);
            // CREATETEXTNODE(): PLAIN TEXT ; APPENDCHILD(): ADDS AN ELEMENT INSIDE ANOTHER
            item.appendChild(document.createTextNode(' ' + data.body));

            // CLOSEST(): THE NEAREST PARENT MATCHING THE SELECTOR (HERE THE PICTURE CARD)
            form.closest('.post').querySelector('.comments').appendChild(item);

            // Empty the text field for the next comment
            form.querySelector('input[name="body"]').value = '';
        });
    }
});
