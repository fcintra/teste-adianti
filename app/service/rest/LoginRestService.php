<?php
/**
 * Login REST Service
 * 
 * @package    service
 * @subpackage rest
 * @author     Anycar Test
 */
use Adianti\Service\AdiantiRestService;

class LoginRestService implements AdiantiRestService
{
    /**
     * Gera token de autenticação
     * 
     * @param array $param Parâmetros da requisição
     * @return array
     */
    public static function getToken($param)
    {
        try {
            $sUsername = $param['username'] ?? '';
            $sPassword = $param['password'] ?? '';
            
            if (empty($sUsername) || empty($sPassword)) {
                throw new Exception('Username e password são obrigatórios');
            }
            
            // Validação simples (em produção, validar credenciais no banco)
            // Por enquanto, aceita qualquer username/password
            $ini = AdiantiApplicationConfig::get();
            $sKey = APPLICATION_NAME . ($ini['general']['seed'] ?? 'anycar_seed_2024');
            
            // Gera token JWT simples
            $aToken = [
                'username' => $sUsername,
                'created_at' => date('Y-m-d H:i:s'),
                'expires' => strtotime('+ 3 hours')
            ];
            
            // Se tiver JWT instalado, usar. Senão, gerar token simples
            if (class_exists('\Firebase\JWT\JWT')) {
                $sToken = \Firebase\JWT\JWT::encode($aToken, $sKey, 'HS256');
            } else {
                // Token simples (em produção, usar JWT)
                $sToken = bin2hex(random_bytes(32));
            }
            
            return [
                'token' => $sToken,
                'token_type' => 'Bearer'
            ];
        } catch (Exception $oException) {
            throw new Exception('Erro ao gerar token: ' . $oException->getMessage());
        }
    }
}
