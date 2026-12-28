(function () {
    'use strict';

    const MB = 1024 * 1024;
    const extensions = { 'image/jpeg': 'jpg', 'image/png': 'png', 'image/webp': 'webp' };
    const mimeByExtension = { jpg: 'image/jpeg', jpeg: 'image/jpeg', png: 'image/png', webp: 'image/webp' };

    function filename(original, type) {
        const stem = original.replace(/\.[^.]+$/, '').normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '').replace(/đ/g, 'd').replace(/Đ/g, 'D')
            .trim().replace(/\s+/g, '_').replace(/[^a-zA-Z0-9_-]/g, '')
            .replace(/^[_-]+|[_-]+$/g, '').slice(0, 120);
        return `${stem || 'anh'}.${extensions[type]}`;
    }

    async function decode(file) {
        if (typeof createImageBitmap === 'function') {
            try {
                const bitmap = await createImageBitmap(file, { imageOrientation: 'from-image' });
                return { image: bitmap, width: bitmap.width, height: bitmap.height, release: () => bitmap.close() };
            } catch (_) {}
        }
        const url = URL.createObjectURL(file);
        try {
            const image = new Image();
            image.src = url;
            await image.decode();
            return { image, width: image.naturalWidth, height: image.naturalHeight, release: () => URL.revokeObjectURL(url) };
        } catch (_) {
            URL.revokeObjectURL(url);
            throw new Error('Không đọc được ảnh. Vui lòng chọn ảnh JPG, PNG hoặc WebP hợp lệ.');
        }
    }

    const encode = (canvas, type, quality) => new Promise((resolve) => canvas.toBlob(resolve, type, quality));

    async function prepare(file, { panorama = false, banner = false } = {}) {
        const type = file.type || mimeByExtension[file.name.split('.').pop().toLowerCase()];
        if (typeof extensions[type] !== 'string' || !file.size || file.size > 20 * MB) {
            throw new Error('Vui lòng chọn ảnh JPG, PNG hoặc WebP không quá 20 MB.');
        }
        const source = await decode(file);
        try {
            const { image, width, height } = source;
            if (!width || !height || width * height > 100000000 || width > 32768 || height > 32768) {
                throw new Error('Kích thước ảnh vượt giới hạn 100 triệu pixel.');
            }
            if (panorama && (width < 512 || width < height)) {
                throw new Error('Panorama cần ảnh ngang rộng ít nhất 512 px.');
            }

            const edge = Math.max(width, height);
            const target = panorama ? 4 * MB : 350 * 1024;
            const maxEdge = panorama ? 8192 : (banner ? 1920 : 1600);
            const minEdge = panorama ? Math.min(edge, 2048) : Math.min(edge, banner ? maxEdge : 640);
            if (edge <= maxEdge && file.size <= target) {
                return new File([file], filename(file.name, type), { type });
            }

            const canvas = document.createElement('canvas');
            const context = canvas.getContext('2d');
            if (!context) throw new Error('Trình duyệt chưa hỗ trợ xử lý ảnh.');
            let size = Math.min(edge, maxEdge);
            let outputType = 'image/webp';
            let best;
            try {
                while (true) {
                    canvas.width = Math.max(1, Math.round(width * size / edge));
                    canvas.height = Math.max(1, Math.round(height * size / edge));
                    context.imageSmoothingQuality = 'high';
                    context.drawImage(image, 0, 0, canvas.width, canvas.height);
                    for (const quality of panorama ? [0.9, 0.84, 0.76] : [0.86, 0.76, 0.66]) {
                        let blob = await encode(canvas, outputType, quality);
                        if (outputType === 'image/webp' && blob?.type !== outputType) {
                            outputType = type === 'image/jpeg' ? 'image/jpeg' : 'image/png';
                            blob = await encode(canvas, outputType, quality);
                        }
                        if (blob?.size && extensions[blob.type] && (!best || blob.size < best.size)) best = blob;
                        if (best && best.size <= target) break;
                        if (outputType === 'image/png') break;
                    }
                    if ((best && best.size <= target) || size <= minEdge) break;
                    size = Math.max(minEdge, Math.floor(size * 0.75));
                }
            } finally {
                canvas.width = canvas.height = 0;
            }
            if (!best || best.size > 20 * MB) throw new Error('Chưa tạo được ảnh đủ nhẹ. Vui lòng thử ảnh khác.');
            return new File([best], filename(file.name, best.type), { type: best.type });
        } finally {
            source.release();
        }
    }

    window.AdminImageUpload = { prepare };
})();
