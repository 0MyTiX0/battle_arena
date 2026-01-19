<?php

// Script pour générer les clés JWT
$passphrase = '86921adcbc8f73e05608ac9b112470395c8d31daabfd2f0443e746ea444059f4';

// Créer le dossier config/jwt s'il n'existe pas
if (!is_dir('config/jwt')) {
    mkdir('config/jwt', 0755, true);
}

// Configuration pour la génération de la clé
$config = [
    "digest_alg" => "sha256",
    "private_key_bits" => 4096,
    "private_key_type" => OPENSSL_KEYTYPE_RSA,
    "config" => "C:/wamp64/bin/apache/apache2.4.62.1/conf/openssl.cnf"
];

// Générer une nouvelle paire de clés
$res = openssl_pkey_new($config);

if ($res === false) {
    echo "Erreur lors de la génération de la clé: " . openssl_error_string() . "\n";
    exit(1);
}

// Extraire la clé privée
$exported = openssl_pkey_export($res, $privateKey, $passphrase, $config);

if (!$exported) {
    echo "Erreur lors de l'export de la clé privée: " . openssl_error_string() . "\n";
    exit(1);
}

// Extraire la clé publique
$details = openssl_pkey_get_details($res);
if ($details === false) {
    echo "Erreur lors de la récupération des détails: " . openssl_error_string() . "\n";
    exit(1);
}
$publicKey = $details["key"];

// Sauvegarder les clés
file_put_contents('config/jwt/private.pem', $privateKey);
file_put_contents('config/jwt/public.pem', $publicKey);

echo "Clés JWT générées avec succès !\n";
echo "- Clé privée : config/jwt/private.pem\n";
echo "- Clé publique : config/jwt/public.pem\n";
