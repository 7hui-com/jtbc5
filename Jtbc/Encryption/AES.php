<?php
//******************************//
// JTBC Powered by jtbc.cn      //
//******************************//
namespace Jtbc\Encryption;

class AES
{
  public static function decrypt(string $argKey, string $argData)
  {
    $result = false;
    $content = base64_decode($argData);
    if (is_string($content))
    {
      $cipher = 'aes-256-gcm';
      $ivLength = openssl_cipher_iv_length($cipher);
      $iv = substr($content, 0, $ivLength);
      $tag = substr($content, -16);
      $ciphertext = substr($content, $ivLength, -16);
      $result = openssl_decrypt($ciphertext, $cipher, $argKey, OPENSSL_RAW_DATA, $iv, $tag, '');
    }
    return $result;
  }

  public static function encrypt(string $argKey, string $argData)
  {
    $tag = '';
    $result = false;
    $cipher = 'aes-256-gcm';
    $iv = random_bytes(openssl_cipher_iv_length($cipher));
    $ciphertext = openssl_encrypt($argData, $cipher, $argKey, OPENSSL_RAW_DATA, $iv, $tag, '', 16);
    if (is_string($ciphertext))
    {
      $result = base64_encode($iv . $ciphertext . $tag);
    }
    return $result;
  }
}