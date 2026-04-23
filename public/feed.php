<?php

require '../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

require '../src/Database.php';
require '../src/ProductRepository.php';
require '../src/FeedGenerator.php';

header('Content-Type: text/xml; charset=utf-8');

$conn = Database::connect();
$repo = new ProductRepository($conn);
$products = $repo->getProducts();

$feed = new FeedGenerator();
$feed->generate($products);
