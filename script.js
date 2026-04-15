const form = document.querySelector("#signup-form");
const message = document.querySelector("#form-message");

if (form && message) {
  form.addEventListener("submit", (event) => {
    event.preventDefault();

    const data = new FormData(form);
    const name = String(data.get("name") || "").trim();
    const email = String(data.get("email") || "").trim();
    const phone = String(data.get("phone") || "").trim();
    const classType = String(data.get("classType") || "").trim();
    const experience = String(data.get("experience") || "").trim();

    message.className = "form-message";

    const isValid =
      name.length > 2 &&
      email.includes("@") &&
      phone.length >= 10 &&
      classType.length > 0 &&
      experience.length > 0;

    if (!isValid) {
      message.textContent =
        "Preencha os campos obrigatórios para solicitar sua inscrição.";
      message.classList.add("is-error");
      return;
    }

    message.textContent =
      "Inscrição recebida. Em breve entraremos em contato para confirmar sua vaga.";
    message.classList.add("is-success");
    form.reset();
  });
}
