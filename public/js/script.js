// =====================================================
// CV BIMA TECHNOLOGIES
// SYSTEM JAVASCRIPT (Laravel & Standalone Compatible)
// =====================================================

const sidebarToggle = document.querySelector("[data-sidebar-toggle]");
const sidebarOverlay = document.querySelector(".cms-sidebar-overlay");

function closeSidebar() {
    document.body.classList.remove("cms-sidebar-open");
}

sidebarToggle?.addEventListener("click", function() {
    document.body.classList.toggle("cms-sidebar-open");
});

sidebarOverlay?.addEventListener("click", closeSidebar);

document.addEventListener("keydown", function(event) {
    if (event.key === "Escape") {
        closeSidebar();
    }
});

// =====================================================
// DOKUMEN
// =====================================================
function getDocuments() {
    const documents = localStorage.getItem("bimaDocuments");
    if (!documents) {
        return [];
    }
    try {
        return JSON.parse(documents);
    } catch (error) {
        return [];
    }
}

// =====================================================
// SIMPAN DOKUMEN
// =====================================================
function saveDocuments(documents) {
    localStorage.setItem("bimaDocuments", JSON.stringify(documents));
}

// =====================================================
// FORMAT UKURAN FILE
// =====================================================
function formatFileSize(bytes) {
    if (bytes === 0) {
        return "0 Bytes";
    }

    const sizes = ["Bytes", "KB", "MB", "GB"];
    const i = Math.floor(Math.log(bytes) / Math.log(1024));

    return parseFloat((bytes / Math.pow(1024, i)).toFixed(2)) + " " + sizes[i];
}

// =====================================================
// FORM UPLOAD DOKUMEN
// =====================================================
const documentForm = document.getElementById("documentForm");

if (documentForm) {
    documentForm.addEventListener("submit", function(event) {
        event.preventDefault();

        const name = document.getElementById("documentName").value.trim();
        const type = document.getElementById("documentType").value;
        const file = document.getElementById("documentFile").files[0];
        const result = document.getElementById("documentResult");

        if (!file) {
            result.innerHTML = `
                <div class="error-document">
                    Silakan pilih file terlebih dahulu.
                </div>
            `;
            return;
        }

        const maxSize = 4 * 1024 * 1024;
        if (file.size > maxSize) {
            result.innerHTML = `
                <div class="error-document">
                    Ukuran file terlalu besar.
                    Maksimal 4 MB untuk penyimpanan browser.
                </div>
            `;
            return;
        }

        const reader = new FileReader();

        reader.onload = function(e) {
            const documents = getDocuments();

            const newDocument = {
                id: Date.now(),
                name: name,
                type: type,
                fileName: file.name,
                fileSize: file.size,
                fileSizeText: formatFileSize(file.size),
                fileData: e.target.result,
                date: new Date().toLocaleString("id-ID")
            };

            documents.push(newDocument);
            saveDocuments(documents);

            documentForm.reset();

            result.innerHTML = `
                <div class="success-document">
                    ✓ Dokumen berhasil dimasukkan.
                </div>
            `;

            renderDocuments();
        };

        reader.readAsDataURL(file);
    });
}

// =====================================================
// TAMPILKAN DOKUMEN
// =====================================================
function renderDocuments() {
    const list = document.getElementById("documentList");
    if (!list) {
        return;
    }

    const documents = getDocuments();

    const documentCount = document.getElementById("documentCount");
    const documentCountLarge = document.getElementById("documentCountLarge");

    if (documentCount) {
        documentCount.textContent = documents.length;
    }

    if (documentCountLarge) {
        documentCountLarge.textContent = documents.length;
    }

    if (documents.length === 0) {
        list.innerHTML = `
            <div class="empty-document">
                <div class="empty-icon">📁</div>
                <h3>Belum Ada Dokumen</h3>
                <p>Dokumen perusahaan yang kamu upload akan muncul di sini.</p>
            </div>
        `;
        return;
    }

    list.innerHTML = "";

    documents
        .slice()
        .reverse()
        .forEach(function(doc) {
            const item = document.createElement("div");
            item.className = "document-item";
            item.innerHTML = `
                <div class="document-file-icon">
                    ${getFileIcon(doc.fileName)}
                </div>

                <div class="document-info">
                    <h3>${escapeHTML(doc.name)}</h3>
                    <p>${escapeHTML(doc.fileName)}</p>

                    <div class="document-meta">
                        <span>${escapeHTML(doc.type)}</span>
                        <span>${doc.fileSizeText}</span>
                        <span>${doc.date}</span>
                    </div>
                </div>

                <div class="document-actions">
                    <button type="button" onclick="viewDocument(${doc.id})" class="document-view">
                        Lihat
                    </button>
                    <button type="button" onclick="deleteDocument(${doc.id})" class="document-delete">
                        Hapus
                    </button>
                </div>
            `;
            list.appendChild(item);
        });
}

// =====================================================
// ICON FILE
// =====================================================
function getFileIcon(fileName) {
    const extension = fileName.split(".").pop().toLowerCase();

    if (extension === "pdf") return "PDF";
    if (extension === "doc" || extension === "docx") return "DOC";
    if (extension === "xls" || extension === "xlsx") return "XLS";
    if (extension === "jpg" || extension === "jpeg" || extension === "png") return "IMG";

    return "FILE";
}

// =====================================================
// LIHAT / DOWNLOAD DOKUMEN
// =====================================================
function viewDocument(id) {
    const documents = getDocuments();
    const doc = documents.find(function(item) {
        return item.id === id;
    });

    if (!doc) return;

    const link = document.createElement("a");
    link.href = doc.fileData;
    link.download = doc.fileName;
    link.target = "_blank";

    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// =====================================================
// HAPUS DOKUMEN
// =====================================================
function deleteDocument(id) {
    const confirmDelete = confirm("Apakah kamu yakin ingin menghapus dokumen ini?");
    if (!confirmDelete) return;

    let documents = getDocuments();
    documents = documents.filter(function(doc) {
        return doc.id !== id;
    });

    saveDocuments(documents);
    renderDocuments();
}

// =====================================================
// HAPUS SEMUA DOKUMEN
// =====================================================
function clearAllDocuments() {
    const documents = getDocuments();
    if (documents.length === 0) {
        alert("Belum ada dokumen yang tersimpan.");
        return;
    }

    const confirmDelete = confirm("Apakah kamu yakin ingin menghapus SEMUA dokumen?");
    if (!confirmDelete) return;

    localStorage.removeItem("bimaDocuments");
    renderDocuments();
}

// =====================================================
// KEAMANAN HTML
// =====================================================
function escapeHTML(text) {
    const div = document.createElement("div");
    div.textContent = text;
    return div.innerHTML;
}

// =====================================================
// ANIMASI NAVBAR SAAT SCROLL
// =====================================================
function initNavbarScroll() {
    const navbar = document.querySelector(".navbar");
    if (!navbar) return;

    function handleScroll() {
        const scrollY = window.scrollY || window.pageYOffset;
        if (scrollY > 40) {
            navbar.classList.add("scrolled");
        } else if (scrollY < 15) {
            navbar.classList.remove("scrolled");
        }
    }

    window.addEventListener("scroll", handleScroll, { passive: true });
    handleScroll();
}

// =====================================================
// ANIMASI GARIS BAWAH NAVBAR (SLIDING INDICATOR)
// =====================================================
function initNavbarIndicator() {
    const nav = document.querySelector(".navbar nav");
    if (!nav) return;

    const links = Array.from(nav.querySelectorAll("a"));
    if (links.length === 0) return;

    const indicator = document.createElement("span");
    indicator.className = "nav-indicator";
    nav.appendChild(indicator);

    function getIndicatorMetrics(link) {
        const style = window.getComputedStyle(link);
        const padLeft = parseFloat(style.paddingLeft) || 0;
        const padRight = parseFloat(style.paddingRight) || 0;
        return {
            left: link.offsetLeft + padLeft,
            top: link.offsetTop + link.offsetHeight - 4.5,
            width: Math.max(0, link.offsetWidth - padLeft - padRight)
        };
    }

    function moveIndicator(link, animate) {
        if (!link) {
            indicator.style.opacity = "0";
            return;
        }
        const metrics = getIndicatorMetrics(link);
        if (!animate) {
            indicator.style.transition = "none";
        } else {
            indicator.style.transition = "";
        }
        indicator.style.opacity = "1";
        indicator.style.width = `${metrics.width}px`;
        indicator.style.transform = `translate3d(${metrics.left}px, ${metrics.top}px, 0)`;

        if (!animate) {
            void indicator.offsetWidth;
            indicator.style.transition = "";
        }
    }

    let activeLink = nav.querySelector("a.active");
    const prevText = sessionStorage.getItem("bimaNavPrevText");
    const prevLink = prevText
        ? links.find(function(a) {
              return a.textContent.trim() === prevText;
          })
        : null;

    if (prevLink && activeLink && prevLink !== activeLink) {
        moveIndicator(prevLink, false);
        nav.classList.add("indicator-ready");
        requestAnimationFrame(function() {
            requestAnimationFrame(function() {
                moveIndicator(activeLink, true);
            });
        });
    } else if (activeLink) {
        moveIndicator(activeLink, false);
        nav.classList.add("indicator-ready");
    } else {
        indicator.style.opacity = "0";
        nav.classList.add("indicator-ready");
    }

    if (activeLink) {
        sessionStorage.setItem("bimaNavPrevText", activeLink.textContent.trim());
    }

    links.forEach(function(link) {
        link.addEventListener("click", function() {
            if (activeLink) {
                sessionStorage.setItem("bimaNavPrevText", activeLink.textContent.trim());
                activeLink.classList.remove("active");
            }
            link.classList.add("active");
            activeLink = link;
            moveIndicator(link, true);
        });
    });

    window.addEventListener("resize", function() {
        if (activeLink) {
            moveIndicator(activeLink, false);
        }
    });

    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(function() {
            if (activeLink) {
                moveIndicator(activeLink, true);
            }
        });
    }
}

// =====================================================
// ANIMASI REVEAL SAAT SCROLL
// =====================================================
function initRevealAnimations() {
    const items = Array.from(document.querySelectorAll(".reveal"));
    if (items.length === 0) return;

    const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    if (reduceMotion) {
        items.forEach(function(item) {
            item.classList.add("is-visible");
        });
        return;
    }

    document.documentElement.classList.add("js");

    let ticking = false;

    function revealVisibleItems() {
        const viewportHeight = window.innerHeight;

        items.forEach(function(item) {
            if (item.classList.contains("is-visible")) return;

            if (item.getBoundingClientRect().top < viewportHeight * 0.9) {
                item.classList.add("is-visible");
            }
        });

        ticking = false;
    }

    function onScroll() {
        if (ticking) return;
        ticking = true;
        window.requestAnimationFrame(revealVisibleItems);
    }

    window.addEventListener("scroll", onScroll, { passive: true });
    window.addEventListener("resize", onScroll);
    revealVisibleItems();
}

// =====================================================
// ANIMASI ANGKA STATISTIK
// =====================================================
function initStatCounters() {
    const numbers = document.querySelectorAll(".hero-stat-num, .home-stat-number");
    if (numbers.length === 0) return;

    const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    function animate(element) {
        if (element.dataset.counted === "1") return;
        element.dataset.counted = "1";

        const raw = element.textContent.trim();
        const match = raw.match(/^([^\d]*)([\d.,]+)(.*)$/);
        if (!match) return;

        const prefix = match[1];
        const suffix = match[3];
        const target = parseFloat(match[2].replace(/[.,]/g, ""));

        if (reduceMotion || !Number.isFinite(target) || target === 0) return;

        const duration = 1500;
        const start = performance.now();

        function step(now) {
            const progress = Math.min(1, (now - start) / duration);
            const eased = 1 - Math.pow(1 - progress, 3);

            element.textContent = prefix + Math.round(target * eased).toLocaleString("id-ID") + suffix;

            if (progress < 1) {
                requestAnimationFrame(step);
            } else {
                element.textContent = raw;
            }
        }

        requestAnimationFrame(step);
    }

    if (!("IntersectionObserver" in window)) {
        numbers.forEach(animate);
        return;
    }

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (!entry.isIntersecting) return;
            animate(entry.target);
            observer.unobserve(entry.target);
        });
    }, { threshold: 0.6 });

    numbers.forEach(function(number) {
        observer.observe(number);
    });
}

// =====================================================
// LOAD DOKUMEN SAAT DASHBOARD DIBUKA
// =====================================================
document.addEventListener("DOMContentLoaded", function() {
    initNavbarScroll();
    initNavbarIndicator();
    initRevealAnimations();
    initStatCounters();
    renderDocuments();
});



