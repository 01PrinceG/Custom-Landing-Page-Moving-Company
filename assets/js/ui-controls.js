/* ----------------------------------------------------
   TOGGLE BETWEEN MANUAL FORM & AUDIO FORM
---------------------------------------------------- */
const manualToggle = document.getElementById("manualToggle");
const audioToggle = document.getElementById("audioToggle");

const manualFormWrapper = document.getElementById("manualFormWrapper");
const audioFormWrapper = document.getElementById("audioFormWrapper");

manualToggle.addEventListener("click", () => {
    manualToggle.classList.add("active");
    audioToggle.classList.remove("active");

    manualFormWrapper.style.display = "block";
    audioFormWrapper.style.display = "none";
});

audioToggle.addEventListener("click", () => {
    audioToggle.classList.add("active");
    manualToggle.classList.remove("active");

    manualFormWrapper.style.display = "none";
    audioFormWrapper.style.display = "block";
});


/* ----------------------------------------------------
   MULTI-STEP FORM LOGIC (MANUAL FORM)
---------------------------------------------------- */
const steps = document.querySelectorAll(".form-step");
let currentStep = 0;

function showStep(index) {
    steps.forEach((step, i) => {
        step.classList.toggle("active", i === index);
    });
}

document.querySelectorAll(".next-step").forEach(btn => {
    btn.addEventListener("click", () => {
        if (currentStep < steps.length - 1) {
            currentStep++;
            showStep(currentStep);
        }
    });
});

document.querySelectorAll(".prev-step").forEach(btn => {
    btn.addEventListener("click", () => {
        if (currentStep > 0) {
            currentStep--;
            showStep(currentStep);
        }
    });
});

// Initialize first step
showStep(0);
