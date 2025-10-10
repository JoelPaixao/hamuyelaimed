// publication.js (substituir o ficheiro atual)
pdfjsLib.GlobalWorkerOptions.workerSrc =
    "https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/pdf.worker.min.js";

let currentPDF = null;
let totalPages = 0;
let currentPage = 1;
let flipbook = null;

async function openFlipbook(pdfUrl) {
    const bookContainer = document.getElementById("book");

    // Destroi qualquer instância antiga
    if (flipbook && typeof flipbook.turn === "function" && flipbook.data("turn")) {
        flipbook.turn("destroy").remove();
    }
    bookContainer.innerHTML = '<div id="flipbook" class="flipbook"></div>';
    flipbook = $("#flipbook");

    // Carregar PDF
    currentPDF = await pdfjsLib.getDocument(pdfUrl).promise;
    totalPages = currentPDF.numPages;
    currentPage = 1;

    const pagesElems = [];

    // Renderizar cada página do PDF para um <canvas>, envolver em .page
    for (let i = 1; i <= totalPages; i++) {
        const page = await currentPDF.getPage(i);
        // Ajusta escala conforme preciso (podes aumentar se as páginas ficarem pequenas)
        const viewport = page.getViewport({ scale: 1.2 });

        const canvas = document.createElement("canvas");
        const ctx = canvas.getContext("2d");
        canvas.width = viewport.width;
        canvas.height = viewport.height;

        await page.render({ canvasContext: ctx, viewport }).promise;

        // Wrapper .page
        const pageDiv = document.createElement("div");
        pageDiv.className = "page";
        // Garante que o canvas ocupe 100% do wrapper
        canvas.style.width = "100%";
        canvas.style.height = "auto";
        pageDiv.appendChild(canvas);

        pagesElems.push(pageDiv);
    }

    // Se número de páginas for ímpar, adiciona uma página em branco para completar o spread
    if (pagesElems.length % 2 !== 0) {
        const blank = document.createElement("div");
        blank.className = "page blank";
        pagesElems.push(blank);
        totalPages = totalPages + 1; // atualiza contagem para exibição
    }

    // Marca capa e contracapa como 'hard' (opcional)
    if (pagesElems.length > 0) pagesElems[0].classList.add("hard");
    if (pagesElems.length > 1) pagesElems[pagesElems.length - 1].classList.add("hard");

    // Anexa todas as páginas ao flipbook
    pagesElems.forEach((el) => flipbook.append(el));

    // Inicializa o turn.js com opções para efeito realista (duas páginas em telas maiores)
    flipbook.turn({
        width: Math.min(1000, document.getElementById("book").clientWidth || 1000),
        height: 600,
        autoCenter: true,
        elevation: 50,
        gradients: true,
        acceleration: true,
        display: window.innerWidth < 768 ? "single" : "double",
        when: {
            turned: function (e, page) {
                currentPage = page;
                updatePageDisplay();
            },
        },
    });

    // Ajuste fino do tamanho do livro com base no conteúdo (opcional, tenta ajustar para caber)
    try {
        const firstCanvas = flipbook.find(".page canvas")[0];
        if (firstCanvas) {
            const pageWidth = firstCanvas.width;
            const modalWidth = document.getElementById("book").clientWidth || 900;

            if (flipbook.turn("display") === "double") {
                // queremos duas páginas lado a lado: largura total = 2 * pageDesiredWidth
                const pageDesired = Math.min(pageWidth, Math.floor(modalWidth * 0.46));
                const bookW = pageDesired * 2;
                const bookH = Math.floor((firstCanvas.height * bookW) / (pageWidth * (flipbook.turn("display") === "double" ? 2 : 1)));
                flipbook.turn("size", bookW, bookH);
            } else {
                const bookW = Math.min(pageWidth, Math.floor(modalWidth * 0.9));
                const bookH = Math.floor((firstCanvas.height * bookW) / pageWidth);
                flipbook.turn("size", bookW, bookH);
            }
        }
    } catch (err) {
        // falha no ajuste fino não impede funcionamento
        console.warn("Ajuste fino do tamanho falhou:", err);
    }

    updatePageDisplay();
}

// Atualiza indicador de página
function updatePageDisplay() {
    const input = document.getElementById("page-number");
    if (input) input.value = `Página ${currentPage} / ${totalPages}`;
}

// Navegação com botões
document.addEventListener("click", function (e) {
    if (!flipbook) return;
    if (e.target && e.target.id === "next-page") {
        flipbook.turn("next");
    } else if (e.target && e.target.id === "prev-page") {
        flipbook.turn("previous");
    }
});

// Abrir PDF ao clicar em um item (.openModalBtn)
document.querySelectorAll(".openModalBtn").forEach((btn) => {
    btn.addEventListener("click", function () {
        const title = this.dataset.title || "Publicação";
        const fileUrl = this.dataset.file;

        const modalTitleEl = document.getElementById("exampleModalLabel") || document.querySelector(".modal-title");
        if (modalTitleEl) modalTitleEl.textContent = title;

        const modal = document.getElementById("exampleModal");
        // Carrega o flipbook quando o modal for realmente mostrado (evita problemas de tamanho)
        modal.addEventListener(
            "shown.bs.modal",
            function () {
                openFlipbook(fileUrl);
            },
            { once: true }
        );
    });
});

// Ao fechar o modal, destrói o flipbook para limpar memória e evitar conflitos
const modalEl = document.getElementById("exampleModal");
if (modalEl) {
    modalEl.addEventListener("hidden.bs.modal", function () {
        if (flipbook && flipbook.data && flipbook.data("turn")) {
            try {
                flipbook.turn("destroy").remove();
            } catch (err) {
                // ignora
            }
        }
        const book = document.getElementById("book");
        if (book) book.innerHTML = "";
        flipbook = null;
        currentPDF = null;
        totalPages = 0;
        currentPage = 1;
    });
}
