// JS da vitrine

// troca o jogo do banner de destaque ao clicar na lista do lado
document.querySelectorAll('.thumb-item').forEach(item => {
    item.addEventListener('click', () => {
        const d = item.dataset;
        document.getElementById('featured-bg').style.backgroundImage = `url('${d.img}')`;
        document.getElementById('featured-title').textContent = d.titulo;
        document.getElementById('featured-title').href = d.link;
        document.getElementById('featured-desc').textContent = d.desc;
        document.getElementById('featured-tag').textContent = d.categoria;
        document.getElementById('featured-price').textContent = d.preco;
        document.getElementById('featured-id').value = d.id;

        document.querySelectorAll('.thumb-item').forEach(t => t.classList.remove('active'));
        item.classList.add('active');
    });
});
