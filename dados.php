<?php
$nomeNegocio = 'Navalha Divina';
$slogan = 'Estilo, cuidado e qualidade para deixar seu visual em dia.';
$contato = '(28) 99999-9999';

$servicos = [
    [
        'nome' => 'Low Fade',
        'descricao' => 'Degradê baixo com acabamento moderno.',
        'preco' => 30.00,
        'disponivel' => true,
        'imagem' => 'https://i.pinimg.com/originals/cc/b9/3c/ccb93c98bd65e0f38b8aa24412d8aa77.jpg'
    ],
    [
        'nome' => 'Mid Fade',
        'descricao' => 'Degradê médio para um visual moderno.',
        'preco' => 30.00,
        'disponivel' => true,
        'imagem' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT8FT-MKe-sj9uWhjNLl63ccfdJBCEuKk8wr1jMgKnj1A&s=10'
    ],
    [
        'nome' => 'Corte Social',
        'descricao' => 'Corte clássico e elegante para qualquer ocasião.',
        'preco' => 30.00,
        'disponivel' => true,
        'imagem' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRRkkYua9cqRTl3KwHMG48V-bag_MBKpVUEcNe7iQkt1Q&s=10'
    ],
    [
        'nome' => 'Barba',
        'descricao' => 'Cuidados e modelagem para deixar sua barba na régua.',
        'preco' => 20.00,
        'disponivel' => true,
        'imagem' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSHaJXNVecgwu0qsj0h7NgMFzlzjxG0dZkk7-R7duTgcQ&s=10'
    ],
    [
        'nome' => 'Corte + Barba',
        'descricao' => 'Corte de cabelo acompanhado de barba completa.',
        'preco' => 45.00,
        'disponivel' => true,
        'imagem' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTZ7DA_UWBTSZ3p9od3in4wau-3Sza7HyvhWvKw94CGRg&s=10'
    ],
    [
        'nome' => 'Sobrancelha',
        'descricao' => 'Ajuste e limpeza para valorizar o visual.',
        'preco' => 10.00,
        'disponivel' => false,
        'imagem' => 'https://images.unsplash.com/photo-1503951914875-452162b0f3f1?auto=format&fit=crop&w=800&q=80'
    ]
];

function e($valor) {
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}
?>
