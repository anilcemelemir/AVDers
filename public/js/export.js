/**
 * Schedule Export Module
 * Uses html2canvas for PNG and jsPDF for PDF export
 */

const ScheduleExport = {
    // Load external libraries dynamically
    async loadLibraries() {
        if (!window.html2canvas) {
            await this.loadScript('https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js');
        }
        if (!window.jspdf) {
            await this.loadScript('https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js');
        }
    },

    loadScript(src) {
        return new Promise((resolve, reject) => {
            const script = document.createElement('script');
            script.src = src;
            script.onload = resolve;
            script.onerror = reject;
            document.head.appendChild(script);
        });
    },

    /**
     * Export schedule as PNG image
     */
    async exportPNG(element, filename = 'schedule.png') {
        await this.loadLibraries();

        // Add export-mode class for styling
        element.classList.add('export-mode');

        try {
            const canvas = await html2canvas(element, {
                backgroundColor: '#ffffff',
                scale: 2, // Higher resolution
                useCORS: true,
                logging: false,
            });

            // Create download link
            const link = document.createElement('a');
            link.download = filename;
            link.href = canvas.toDataURL('image/png');
            link.click();
        } finally {
            element.classList.remove('export-mode');
        }
    },

    /**
     * Export schedule as PDF
     */
    async exportPDF(element, filename = 'schedule.pdf') {
        await this.loadLibraries();

        element.classList.add('export-mode');

        try {
            const canvas = await html2canvas(element, {
                backgroundColor: '#ffffff',
                scale: 2,
                useCORS: true,
                logging: false,
            });

            const { jsPDF } = window.jspdf;
            const imgData = canvas.toDataURL('image/png');

            // Calculate dimensions for A4 landscape
            const pdf = new jsPDF({
                orientation: 'landscape',
                unit: 'mm',
                format: 'a4',
            });

            const pageWidth = pdf.internal.pageSize.getWidth();
            const pageHeight = pdf.internal.pageSize.getHeight();

            const imgWidth = pageWidth - 20; // 10mm margins
            const imgHeight = (canvas.height * imgWidth) / canvas.width;

            const x = 10;
            const y = (pageHeight - imgHeight) / 2;

            pdf.addImage(imgData, 'PNG', x, y, imgWidth, imgHeight);
            pdf.save(filename);
        } finally {
            element.classList.remove('export-mode');
        }
    },

    /**
     * Export as phone wallpaper (1080x1920)
     */
    async exportWallpaper(element, filename = 'schedule_wallpaper.png') {
        await this.loadLibraries();

        element.classList.add('export-mode', 'wallpaper-mode');

        try {
            const canvas = await html2canvas(element, {
                backgroundColor: '#1a1a2e',
                scale: 3,
                useCORS: true,
                logging: false,
                width: 360,
                height: 640,
            });

            // Create final canvas at phone resolution
            const finalCanvas = document.createElement('canvas');
            finalCanvas.width = 1080;
            finalCanvas.height = 1920;
            const ctx = finalCanvas.getContext('2d');

            // Fill background
            ctx.fillStyle = '#1a1a2e';
            ctx.fillRect(0, 0, 1080, 1920);

            // Draw schedule centered
            const x = (1080 - canvas.width) / 2;
            const y = (1920 - canvas.height) / 2;
            ctx.drawImage(canvas, x, y);

            // Download
            const link = document.createElement('a');
            link.download = filename;
            link.href = finalCanvas.toDataURL('image/png');
            link.click();
        } finally {
            element.classList.remove('export-mode', 'wallpaper-mode');
        }
    }
};

// Export functions for global use
window.ScheduleExport = ScheduleExport;
