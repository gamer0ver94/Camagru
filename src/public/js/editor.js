var form           = document.getElementById('editor-form');
var video          = document.getElementById('video');
var canvas         = document.getElementById('canvas');
var photoInput     = document.getElementById('photo');
var captureButton  = document.getElementById('capture');
var uploadInput    = document.getElementById('upload');
var uploadButton   = document.getElementById('upload-button');
var previewOverlay = document.getElementById('preview-overlay');
var webcamError    = document.getElementById('webcam-error');

var webcamReady = false;

function updateButtons() {
    var overlayChosen = form.querySelector('input[name="overlay"]:checked') !== null;

    captureButton.disabled = !(overlayChosen && webcamReady);
    uploadButton.disabled = !(overlayChosen && uploadInput.files.length > 0);
}

function showWebcamError() {
    webcamError.hidden = false;
}

function showStream(stream) {
    if ('srcObject' in video) {
        video.srcObject = stream;
    } else {
        video.src = window.URL.createObjectURL(stream);
    }
}

video.addEventListener('loadeddata', function () {
    webcamReady = video.videoWidth > 0 && video.videoHeight > 0;
    updateButtons();
});

if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
    navigator.mediaDevices.getUserMedia({ video: true })
        .then(showStream)
        .catch(showWebcamError);
} else {
    var legacyGetUserMedia = navigator.getUserMedia || navigator.webkitGetUserMedia || navigator.mozGetUserMedia;
    if (legacyGetUserMedia) {
        legacyGetUserMedia.call(navigator, { video: true }, showStream, showWebcamError);
    } else {
        showWebcamError();
    }
}

form.addEventListener('change', function (event) {
    if (event.target.name === 'overlay') {
        previewOverlay.src = '/overlays/' + event.target.value;
        previewOverlay.hidden = false;
    }
    updateButtons();
});

captureButton.addEventListener('click', function () {
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;

    canvas.getContext('2d').drawImage(video, 0, 0);

    photoInput.value = canvas.toDataURL('image/jpeg', 0.9);

    uploadInput.value = '';

    form.submit();
});
