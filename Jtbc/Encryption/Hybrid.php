<?php
//******************************//
// JTBC Powered by jtbc.cn      //
//******************************//
namespace Jtbc\Encryption;
use Jtbc\Random;
use Jtbc\String\StringHelper;

class Hybrid
{
  public static function decrypt(string $argPrivateKey, string $argKey, string $argData)
  {
    $result = false;
    $key = RSA::privateDecrypt($argKey, $argPrivateKey, OPENSSL_PKCS1_OAEP_PADDING);
    if (is_string($key) && strlen($key) === 32)
    {
      $result = AES::decrypt($key, $argData);
    }
    return $result;
  }

  public static function encrypt(string $argPublicKey, string $argData)
  {
    $result = false;
    $plainKey = Random::getRandomMix(32);
    $key = RSA::publicEncrypt($plainKey, $argPublicKey, OPENSSL_PKCS1_OAEP_PADDING);
    $ciphertext = AES::encrypt($plainKey, $argData);
    if (is_string($key) && is_string($ciphertext))
    {
      $result = ['key' => $key, 'ciphertext' => $ciphertext];
    }
    return $result;
  }

  public static function seal(string $argPublicKey, string $argData)
  {
    $result = false;
    $content = self::encrypt($argPublicKey, $argData);
    if (is_array($content) && array_key_exists('key', $content) && array_key_exists('ciphertext', $content))
    {
      $result = $content['key'] . '|' . $content['ciphertext'];
    }
    return $result;
  }

  public static function unseal(string $argPrivateKey, string $argData)
  {
    $result = false;
    if (str_contains($argData, '|'))
    {
      $result = self::decrypt($argPrivateKey, StringHelper::getClippedString($argData, '|', 'left'), StringHelper::getClippedString($argData, '|', 'right'));
    }
    return $result;
  }
}