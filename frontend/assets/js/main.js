// --- DICCIONARIO DE EMPLEADOS POR ÁREA ---
const funcionariosPorArea = {
    "Sistemas": ["Ing. Carlos Mendoza", "Lic. Ana Torres", "Tec. Juan Perez"],
    "Recursos Humanos": ["Lic. Marta Silva", "Abog. Pedro Rojas"],
    "Gerencia": ["Dr. Luis Alcantara", "Dra. Sofia Mendez"],
    "Logística": ["Sr. Roberto Gomez", "Sra. Carmen Ruiz"],
    "default": ["Director de Área", "Asistente General"]
};

function cargarFuncionarios() {
    const selectDespacho = document.getElementById("id_despacho");
    const selectFuncionario = document.getElementById("persona_visitada_select");
    const divManual = document.getElementById("div_ingreso_manual");
    const inputManual = document.getElementById("persona_visitada_manual");

    selectFuncionario.innerHTML = "<option value=''>Seleccione un funcionario...</option>";
    divManual.style.display = "none";
    inputManual.value = "";
    inputManual.removeAttribute("required");

    if (selectDespacho.value === "") {
        selectFuncionario.innerHTML = "<option value=''>Primero seleccione un despacho...</option>";
        return;
    }

    const nombreDespacho = selectDespacho.options[selectDespacho.selectedIndex].getAttribute("data-nombre");
    const lista = funcionariosPorArea[nombreDespacho] || funcionariosPorArea["default"];

    lista.forEach(nombre => {
        const option = document.createElement("option");
        option.value = nombre;
        option.textContent = nombre;
        selectFuncionario.appendChild(option);
    });

    const optionOtro = document.createElement("option");
    optionOtro.value = "Otro";
    optionOtro.textContent = "➕ Ingresar otro manualmente...";
    selectFuncionario.appendChild(optionOtro);
}

function manejarSeleccion() {
    const selectFuncionario = document.getElementById("persona_visitada_select");
    const divManual = document.getElementById("div_ingreso_manual");
    const inputManual = document.getElementById("persona_visitada_manual");

    if (selectFuncionario.value === "Otro") {
        divManual.style.display = "block";
        inputManual.setAttribute("required", "required");
        inputManual.focus();
    } else {
        divManual.style.display = "none";
        inputManual.removeAttribute("required");
        inputManual.value = "";
    }
}