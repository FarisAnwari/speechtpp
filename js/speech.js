// alert("NEW speech.js loaded");

const speechButton = document.getElementById("speechButton");
const statusText = document.getElementById("status");
const textBox = document.getElementById("box");

const SpeechRecognition =
    window.SpeechRecognition ||
    window.webkitSpeechRecognition;

let recognition;
let finalTranscript = "";
let isListening = false;

if (SpeechRecognition) {

    recognition = new SpeechRecognition();

    recognition.lang = "id-ID";

    recognition.continuous = true;

    recognition.interimResults = true;

    recognition.onstart = function () {

        isListening = true;

        statusText.innerText =
            "Status: Listening...";

        speechButton.innerHTML =
            `<i class="bi bi-stop-fill"></i>
            Hentikan Transkripsi`;
    };

    recognition.onend = function () {

        isListening = false;

        statusText.innerText =
            "Status: Stopped";

        
        speechButton.innerHTML =
            `<i class="bi bi-mic-fill"></i>
            Mulai Transkripsi`;
    };

    recognition.onerror = function (event) {
        statusText.innerText =
            "Error: " + event.error;
    };

    recognition.onresult = function (event) {

        let interimTranscript = "";

        for (
            let i = event.resultIndex;
            i < event.results.length;
            i++
        ) {

            let transcript =
                event.results[i][0].transcript;

            if (event.results[i].isFinal) {
                finalTranscript += transcript + " ";
            } else {
                interimTranscript += transcript;
            }
        }

        textBox.value =
            finalTranscript + interimTranscript;
    };

} else {

    alert(
        "Speech Recognition tidak didukung browser ini, mohon gunakan browser berbasis Chromium."
    );
}

function toggleSpeech() {

    console.log("Button clicked");

    if (!recognition) {
        console.log("Recognition is null");
        return;
    }

    if (isListening) {
        recognition.stop();
    } else {
        recognition.start();
    }

}

function clearEntry() {
    if (recognition && isListening) {
        recognition.stop();
    }

    finalTranscript = "";

    textBox.value = "";

    statusText.innerText =
        "Status: Idle";
}

// function startSpeech() {

//     if (recognition) {
//         recognition.start();
//     }
// }

// function stopSpeech() {

//     if (recognition) {
//         recognition.stop();
//     }
// }

textBox.addEventListener("input", function () {
    if (this.value === "") {
        finalTranscript = "";
    }
});