from PIL import Image

# Abrir as imagens PNG (certifique-se que são RGBA ou RGB)
images = [Image.open(f'{i}.png').convert('RGBA') for i in range(1, 11)]

# Converter cada imagem para 'P' com paleta adaptativa e transparência correta
converted_images = []
for img in images:
    # Converter para P com paleta adaptativa
    p_img = img.convert('RGBA').convert('P', palette=Image.ADAPTIVE, colors=255)
    converted_images.append(p_img)

# Salvar GIF com parâmetros corretos
converted_images[0].save(
    'animacao.gif',
    save_all=True,
    append_images=converted_images[1:],
    duration=100,     # tempo entre frames
    loop=0,           # loop infinito
    disposal=2        # remove frame anterior
)
