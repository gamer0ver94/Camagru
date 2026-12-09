// Editor page: start the webcam, show the chosen overlay, take the picture.
// Only browser built-in features are used (no library).

// ===== Page elements =====
// DOCUMENT.GETELEMENTBYID(): FINDS THE HTML ELEMENT WITH THIS ID
var form           = document.getElementById('editor-form');
var video          = document.getElementById('video');
var canvas         = document.getElementById('canvas');
var photoInput     = document.getElementById('photo');
var captureButton  = document.getElementById('capture');
var uploadInput    = document.getElementById('upload');
var uploadButton   = document.getElementById('upload-button');
var previewOverlay = document.getElementById('preview-overlay');
var webcamError    = document.getElementById('webcam-error');

// Becomes true when the webcam is showing an image
var webcamReady = false;

// ===== Buttons on/off =====
// The buttons only work when an overlay is selected
function updateButtons() {
    // QUERYSELECTOR(): FINDS THE FIRST ELEMENT MATCHING A CSS SELECTOR (NULL IF NONE)
    var overlayChosen = form.querySelector('input[name="overlay"]:checked') !== null;

    // .DISABLED: TRUE = THE BUTTON CAN'T BE CLICKED
    captureButton.disabled = !(overlayChosen && webcamReady);
    // .FILES: THE FILES PICKED IN A FILE INPUT
    uploadButton.disabled = !(overlayChosen && uploadInput.files.length > 0);
}

// ===== 1. Start the webcam =====
if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
    // GETUSERMEDIA(): ASKS PERMISSION AND OPENS THE WEBCAM
    // .THEN() RUNS IF IT WORKED, .CATCH() RUNS IF IT FAILED
    navigator.mediaDevices.getUserMedia({ video: true })
        .then(function (stream) {
            // SRCOBJECT: SHOWS THE LIVE WEBCAM STREAM IN THE <VIDEO>
            video.srcObject = stream;
            webcamReady = true;
            updateButtons();
        })
        .catch(function () {
            // No webcam, or permission refused: the user can still upload
            webcamError.hidden = false;
        });
} else {
    // Old browser, or page not on localhost/HTTPS
    webcamError.hidden = false;
}

// ===== 2. Overlay chosen or file picked =====
// ADDEVENTLISTENER(): RUNS A FUNCTION WHEN SOMETHING HAPPENS ('change', 'click'...)
// 'CHANGE': FIRES WHEN A RADIO BUTTON OR FILE INPUT INSIDE THE FORM CHANGES
form.addEventListener('change', function (event) {
    // EVENT.TARGET: THE ELEMENT THAT CHANGED
    if (event.target.name === 'overlay') {
        // Show the chosen overlay on top of the webcam (live preview)
        previewOverlay.src = '/overlays/' + event.target.value;
        // .HIDDEN: FALSE = SHOW THE ELEMENT
        previewOverlay.hidden = false;
    }
    updateButtons();
});

// ===== 3. Take the picture =====
captureButton.addEventListener('click', function () {
    // Make the canvas the same size as the webcam image
    // VIDEOWIDTH / VIDEOHEIGHT: REAL SIZE OF THE WEBCAM IMAGE
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;

    // GETCONTEXT('2d'): GIVES THE DRAWING TOOLS OF THE CANVAS
    // DRAWIMAGE(): DRAWS THE CURRENT VIDEO FRAME INTO THE CANVAS
    canvas.getContext('2d').drawImage(video, 0, 0);

    // TODATAURL(): TURNS THE CANVAS INTO TEXT "data:image/jpeg;base64,..." (0.9 = QUALITY)
    photoInput.value = canvas.toDataURL('image/jpeg', 0.9);

    // Send only the webcam picture, not a file
    uploadInput.value = '';

    // SUBMIT(): SENDS THE FORM TO THE SERVER (WHICH DOES THE MERGE)
    form.submit();
});
