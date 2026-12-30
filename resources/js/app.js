//const { Dropdown } = require("bootstrap")
/*=============== BANDEJA DE CORREO / VISTA DOBLE ===============*/

document.addEventListener('DOMContentLoaded', () => {
    const items = document.querySelectorAll('.mensaje-item');
    const asuntoEl = document.getElementById('detalle-asunto');
    const nombreEl = document.getElementById('detalle-nombre');
    const emailEl = document.getElementById('detalle-correo');
    const fechaEl = document.getElementById('detalle-fecha');
    const cuerpoEl = document.getElementById('detalle-cuerpo');

    items.forEach((item) => {
        item.addEventListener('click', async () => {
            items.forEach((el) => el.classList.remove('is-active'));
            item.classList.add('is-active');

            const url = item.dataset.url;

            try {
                const response = await fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                });

                if (!response.ok) throw new Error('Error al cargar el mensaje');

                const data = await response.json();

                if (asuntoEl) asuntoEl.textContent = data.asunto ?? 'Sin dato';
                if (nombreEl) nombreEl.textContent = data.nombre ?? 'Sin dato';
                if (emailEl) emailEl.textContent = data.correo ?? 'Sin dato';
                if (fechaEl) fechaEl.textContent = data.fecha ?? 'Sin dato';
                if (cuerpoEl) cuerpoEl.textContent = data.cuerpo ?? 'Sin dato';
            } catch (error) {
                if (cuerpoEl) cuerpoEl.textContent = 'No se pudo cargar el mensaje.';
            }
        });
    });
});

/*=============== NAV BAR SHOW MENU ===============*/
const navMenu = document.getElementById('menu-nav'),
      navToggle = document.getElementById('menu-toggle'),
      navClose = document.getElementById('menu-close')

/* Menu show */
if(navToggle){
   navToggle.addEventListener('click', () =>{
      navMenu.classList.add('visible-menu')
   })
}

/* Menu hidden */
if(navClose){
   navClose.addEventListener('click', () =>{
      navMenu.classList.remove('visible-menu')
   })
}
/* INDICADOR ACTIVO NAV BAR */

const menuLinks = document.querySelectorAll(".nav__link");

const handleClick = (e) => {
    menuLinks.forEach((link) => {
        link.classList.remove("is-active");
    });

    e.currentTarget.classList.add("is-active");
};

menuLinks.forEach((link) => {
    link.addEventListener("click", handleClick);
});


/*=============== SHOW ITEM TABLA ===============*/
document.querySelectorAll(".toggle-btn").forEach((btn) => {
  btn.addEventListener("click", function () {
    const row = this.closest("tr");
    row.classList.toggle("open");
  });
});

/*=============== ALERT MODAL ===============*/
function openModalElement(modalContainer) {
    if (!modalContainer) return;

    clearTimeout(modalContainer._closeTimer);
    modalContainer.classList.add('show-modal');

    requestAnimationFrame(() => {
        requestAnimationFrame(() => {
            modalContainer.classList.add('is-visible');
        });
    });
}

function closeModalElement(modalContainer) {
    if (!modalContainer) return;

    const modalBox = modalContainer.querySelector('.modal__box');
    modalContainer.classList.remove('is-visible');

    const finishClose = () => {
        if (!modalContainer.classList.contains('is-visible')) {
            modalContainer.classList.remove('show-modal');
        }
        clearTimeout(modalContainer._closeTimer);
    };

    if (modalBox) {
        modalBox.addEventListener('transitionend', finishClose, { once: true });
    }

    modalContainer._closeTimer = setTimeout(finishClose, 300);
}

document.addEventListener('click', (e) => {
    const openBtn = e.target.closest('.js-open-modal');
    if (openBtn) {
        e.preventDefault();
        const modalContainer = document.getElementById(openBtn.dataset.modal);
        openModalElement(modalContainer);
        return;
    }

    const closeBtn = e.target.closest('.close-modal');
    if (closeBtn) {
        const modalContainer = closeBtn.closest('.modal');
        closeModalElement(modalContainer);
        return;
    }

    // Cerrar si se hace clic directamente sobre el fondo oscuro (.modal__box)
    if (e.target.classList.contains('modal__box')) {
        const modalContainer = e.target.closest('.modal');
        closeModalElement(modalContainer);
    }
});

/*=============== ANIMACION ACORDEON ===============*/

document.querySelectorAll('.acordeon-item').forEach((details) => {
    const summary = details.querySelector('.acordeon-header');
    const collapse = details.querySelector('.acordeon-collapse');

    summary.addEventListener('click', (e) => {
        e.preventDefault();

        if (!details.classList.contains('is-open')) {
            details.open = true;
            requestAnimationFrame(() => {
                details.classList.add('is-open');
            });
        } else {
            details.classList.remove('is-open');
            collapse.addEventListener(
                'transitionend',
                () => {
                    if (!details.classList.contains('is-open')) {
                        details.open = false;
                    }
                },
                { once: true }
            );
        }
    });
});

/*=============== BOTON DESCARGAR CV ===============*/
const downloadBtn = document.getElementById('downloadBtn');
const progressBar = document.getElementById('progressBar');
const btnText = document.getElementById('btnText');
const btnIcon = document.getElementById('btnIcon');

const downloadIconSVG = `
  <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
  <polyline points="7 10 12 15 17 10"></polyline>
  <line x1="12" y1="15" x2="12" y2="3"></line>
`;

const checkIconSVG = `
  <polyline points="20 6 9 17 4 12"></polyline>
`;

if (downloadBtn) {
  downloadBtn.addEventListener('click', () => {
    if (downloadBtn.classList.contains('downloading') || downloadBtn.classList.contains('completed')) {
      return;
    }

    downloadBtn.classList.add('downloading');
    let progress = 0;

    const interval = setInterval(() => {
      progress += Math.floor(Math.random() * 6) + 2;

      if (progress >= 100) {
        progress = 100;
        clearInterval(interval);
        finishDownload();
      }

      if (progressBar) progressBar.style.width = `${progress}%`;
      if (btnText) btnText.textContent = `Preparando... ${progress}%`;
    }, 120);
  });
}

function finishDownload() {
  if (!downloadBtn) return;

  downloadBtn.classList.remove('downloading');
  downloadBtn.classList.add('completed');
  if (btnText) btnText.textContent = '¡Descargado!';
  if (btnIcon) btnIcon.innerHTML = checkIconSVG;

  triggerFileDownload();

  setTimeout(() => {
    resetButton();
  }, 3000);
}

function triggerFileDownload() {
  if (!downloadBtn) return;

  const fileUrl = downloadBtn.getAttribute('data-file');
  const fileName = downloadBtn.getAttribute('data-filename');

  if (!fileUrl) return;

  const link = document.createElement('a');
  link.href = fileUrl;
  if (fileName) link.download = fileName;

  document.body.appendChild(link);
  link.click();
  document.body.removeChild(link);
}

function resetButton() {
  if (!downloadBtn) return;

  downloadBtn.classList.remove('completed');
  if (progressBar) progressBar.style.width = '0%';
  if (btnText) btnText.textContent = 'Descargar CV';
  if (btnIcon) btnIcon.innerHTML = downloadIconSVG;
}


//========= VISTA PREVIA IMG FORM
// const objectUrls = new WeakMap();

// function previewImage(event, selector) {
//     const input = event.target;
//     const img = document.querySelector(selector);
//     const wrapper = document.getElementById('previewWrapper');
//     const uploadBox = input?.closest('.img-upload');
//     const clearBtn = document.getElementById('clearPreviewBtn');
//     const file = input?.files?.[0];

//     if (!img || !uploadBox) return;

//     const previousUrl = objectUrls.get(img);
//     if (previousUrl) {
//         URL.revokeObjectURL(previousUrl);
//         objectUrls.delete(img);
//     }

//     if (!file) {
//         img.removeAttribute('src');
//         if (wrapper) wrapper.hidden = true;
//         uploadBox.classList.remove('has-preview');
//         if (clearBtn) clearBtn.hidden = true;
//         return;
//     }

//     const nextUrl = URL.createObjectURL(file);
//     objectUrls.set(img, nextUrl);
//     img.src = nextUrl;

//     if (wrapper) wrapper.hidden = false;
//     uploadBox.classList.add('has-preview');
//     if (clearBtn) clearBtn.hidden = false;
// }

// document.addEventListener('DOMContentLoaded', () => {
//     const input = document.getElementById('foto-upload');
//     const clearBtn = document.getElementById('clearPreviewBtn');

//     input?.addEventListener('change', (event) => {
//         previewImage(event, '#imgPreview');
//     });

//     clearBtn?.addEventListener('click', () => {
//         if (!input) return;
//         input.value = '';
//         previewImage({ target: input }, '#imgPreview');
//     });
// });

document.addEventListener('DOMContentLoaded', () => {
    const fileInput = document.getElementById('foto-upload');
    const removeInput = document.getElementById('removeImagenInput');
    const previewWrapper = document.getElementById('previewWrapper');
    const imgPreview = document.getElementById('imgPreview');
    const clearBtn = document.getElementById('clearPreviewBtn');
    const box = document.querySelector('.img-upload');

    if (!fileInput || !previewWrapper || !imgPreview) return;

    let objectUrl = null;

    fileInput.addEventListener('change', () => {
        const file = fileInput.files?.[0];
        if (!file) return;

        if (objectUrl) URL.revokeObjectURL(objectUrl);
        objectUrl = URL.createObjectURL(file);

        imgPreview.src = objectUrl;
        previewWrapper.hidden = false;
        if (clearBtn) clearBtn.hidden = false;
        if (removeInput) removeInput.value = '0';
        box?.classList.add('has-preview');
    });

    clearBtn?.addEventListener('click', () => {
        if (objectUrl) {
            URL.revokeObjectURL(objectUrl);
            objectUrl = null;
        }

        fileInput.value = '';
        imgPreview.src = '';
        previewWrapper.hidden = true;
        clearBtn.hidden = true;
        if (removeInput) removeInput.value = '1';
        box?.classList.remove('has-preview');
    });
});