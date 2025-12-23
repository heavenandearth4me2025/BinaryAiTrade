<?php

namespace App\Services\Wallets;
use Soneso\StellarSDK\Crypto\KeyPair;


class StellarWallet{

    public static function generateStellar(){

        $keyPair = KeyPair::random();

        $publicKey = $keyPair->getAccountId();     // Stellar wallet address
        $privateKey = $keyPair->getSecretSeed();   // Private key
        
        return [
            'name' => 'XLM',
            'address' => $publicKey,
            'privateKey' => $privateKey,
        ];

    }


}