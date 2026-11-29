let cropper;
const txtCaminhoImagem = document.getElementById('txtCaminhoImagem');
const previsaoImagem = document.getElementById('previsaoImagem');
const btnUpload = document.getElementById('btnUpload');

btnUpload.style.display = 'none';

const areaCropper = document.getElementById('areaCropper');

txtCaminhoImagem.addEventListener('change', (event) => {
    const file = event.target.files[0];

    if (file) {
        areaCropper.classList.add('ativo');

        const reader = new FileReader();
        reader.onload = () => {
            previsaoImagem.src = reader.result;
            previsaoImagem.style.display = 'block';

            if (cropper) {
                cropper.destroy();
            }

            cropper = new Cropper(previsaoImagem, {
                aspectRatio: 1,
                viewMode: 1, // impede que a area de corte ultrapasse os limites
                autoCropArea: 0.8, // define o tamanho inicila da area
                responsive: true, // cropper se ajsuta ao tamanho da tela
                background: false, //esconde fundo quadriculado
                movable: true, // permite arrastar imagem
                zoomable: true, // permite aproximar ou afastar a imagem
                cropBoxMovable: true, // permite mover o retangulo de corte
                cropBoxResizable: true // permite aumentar ou diminuir o retangulo
            });

            btnUpload.style.display = 'inline';
            btnUpload.textContent = 'APLICAR RECORTE';
        };

        reader.readAsDataURL(file);
    }
});

btnUpload.addEventListener('click', () => {
    if (cropper) {
        cropper.getCroppedCanvas({
            width: 300,
            height: 300
        }).toBlob((blob) => {
            if (!blob) {
                alert('Não foi possível recortar a imagem.');
                return;
            }

            const imagemRecortada = new File (
                [blob],
                'foto-perfil.png',
                { type: 'image/png' }
            );
            
            // substituindo o arquivo original pelo recortado
            const arquivos = new DataTransfer();
            arquivos.items.add(imagemRecortada);

            txtCaminhoImagem.files = arquivos.files;

            // atualia a previa para mostrar o recorte aplicado
            previsaoImagem.src = URL.createObjectURL(imagemRecortada);

            cropper.destroy();
            cropper = null;

            btnUpload.textContent = 'RECORTE APLICADO';
        });
    }
});