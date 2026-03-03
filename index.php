<?php
/**
 * Bootstrap - API REST Anycar
 * Detecta requisições REST e roteia para os serviços
 */
require_once 'init.php';

// Detecta se é uma requisição REST
$bIsRest = false;
$sPath = $_SERVER['REQUEST_URI'] ?? '/';
$sPath = strtok($sPath, '?');

// Remove o caminho base se existir
$sScriptName = $_SERVER['SCRIPT_NAME'] ?? '';
if ($sScriptName && strpos($sPath, $sScriptName) === 0) {
    $sPath = substr($sPath, strlen(dirname($sScriptName)));
}
$sPath = '/' . ltrim($sPath, '/');

// Detecta rotas REST
if (preg_match('#^/(login|registros)/?$#', $sPath) || preg_match('#^/registros/(\d+)/?$#', $sPath)) {
    $bIsRest = true;
}

// Se for REST, processa como API
if ($bIsRest) {
    header('Content-Type: application/json; charset=utf-8');
    
    try {
        $sMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $aRequest = array_merge($_GET, $_POST);
        
        // Lê JSON do body se existir
        $sBody = file_get_contents('php://input');
        if (!empty($sBody)) {
            $aJsonData = json_decode($sBody, true);
            if ($aJsonData) {
                $aRequest = array_merge($aRequest, $aJsonData);
            }
        }
        
        // Roteamento REST
        try {
            if ($sMethod === 'POST' && preg_match('#^/login/?$#', $sPath)) {
                // Login
                try {
                    $aResponse = AdiantiCoreApplication::execute('LoginRestService', 'getToken', $aRequest, 'rest');
                    http_response_code(200);
                    echo json_encode([
                        'status' => 'success',
                        'message' => 'Login realizado com sucesso',
                        'data' => $aResponse
                    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
                } catch (Exception $oException) {
                    http_response_code(400);
                    echo json_encode([
                        'status' => 'error',
                        'message' => $oException->getMessage(),
                        'data' => null
                    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
                }
            }
            elseif ($sMethod === 'GET' && preg_match('#^/registros/?$#', $sPath)) {
                // Listar produtos
                try {
                    $oService = new ProductRestService();
                    $aResponse = $oService->handle($aRequest);
                    http_response_code(200);
                    echo json_encode([
                        'status' => 'success',
                        'message' => 'Produtos listados com sucesso',
                        'data' => $aResponse
                    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
                } catch (Exception $oException) {
                    http_response_code(500);
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'Erro ao listar produtos: ' . $oException->getMessage(),
                        'data' => null
                    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
                }
            }
            elseif ($sMethod === 'POST' && preg_match('#^/registros/?$#', $sPath)) {
                // Criar produto
                try {
                    $oService = new ProductRestService();
                    $aResponse = $oService->handle($aRequest);
                    http_response_code(201);
                    echo json_encode([
                        'status' => 'success',
                        'message' => 'Produto criado com sucesso',
                        'data' => $aResponse
                    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
                } catch (Exception $oException) {
                    $iCode = (strpos($oException->getMessage(), 'obrigatória') !== false || 
                             strpos($oException->getMessage(), 'deve ser') !== false) ? 400 : 500;
                    http_response_code($iCode);
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'Erro ao criar produto: ' . $oException->getMessage(),
                        'data' => null
                    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
                }
            }
            elseif ($sMethod === 'PUT' && preg_match('#^/registros/(\d+)/?$#', $sPath, $aMatches)) {
                // Atualizar produto
                try {
                    $aRequest['id'] = $aMatches[1];
                    $oService = new ProductRestService();
                    $aResponse = $oService->handle($aRequest);
                    http_response_code(200);
                    echo json_encode([
                        'status' => 'success',
                        'message' => 'Produto atualizado com sucesso',
                        'data' => $aResponse
                    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
                } catch (Exception $oException) {
                    $iCode = (strpos($oException->getMessage(), 'não encontrado') !== false) ? 404 : 
                            ((strpos($oException->getMessage(), 'obrigatória') !== false || 
                              strpos($oException->getMessage(), 'deve ser') !== false) ? 400 : 500);
                    http_response_code($iCode);
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'Erro ao atualizar produto: ' . $oException->getMessage(),
                        'data' => null
                    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
                }
            }
            elseif ($sMethod === 'DELETE' && preg_match('#^/registros/(\d+)/?$#', $sPath, $aMatches)) {
                // Deletar produto
                try {
                    $aRequest['id'] = $aMatches[1];
                    $oService = new ProductRestService();
                    $oService->handle($aRequest);
                    http_response_code(200);
                    echo json_encode([
                        'status' => 'success',
                        'message' => 'Produto removido com sucesso',
                        'data' => null
                    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
                } catch (Exception $oException) {
                    $iCode = (strpos($oException->getMessage(), 'não encontrado') !== false) ? 404 : 500;
                    http_response_code($iCode);
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'Erro ao deletar produto: ' . $oException->getMessage(),
                        'data' => null
                    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
                }
            }
            else {
                http_response_code(404);
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Endpoint não encontrado',
                    'data' => null
                ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            }
        } catch (Exception $oException) {
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'message' => 'Erro interno do servidor: ' . $oException->getMessage(),
                'data' => null
            ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        }
    } catch (Exception $oException) {
        http_response_code(500);
        echo json_encode([
            'status' => 'error',
            'message' => $oException->getMessage(),
            'data' => null
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }
    exit;
}

// Se não for REST, usa o index.php padrão do template
$ini = AdiantiApplicationConfig::get();
$theme  = $ini['general']['theme'];
$class  = isset($_REQUEST['class']) ? $_REQUEST['class'] : '';
$public = in_array($class, !empty($ini['permission']['public_classes']) ? $ini['permission']['public_classes'] : []);

new TSession;
ApplicationAuthenticationService::checkMultiSession();
ApplicationTranslator::setLanguage( TSession::getValue('user_language'), true );

if ( TSession::getValue('logged') )
{
    if (isset($_REQUEST['template']) AND $_REQUEST['template'] == 'iframe')
    {
        $content = file_get_contents("app/templates/{$theme}/iframe.html");
    }
    else
    {
        $content = file_get_contents("app/templates/{$theme}/layout.html");
        $content = str_replace('{MENU}', AdiantiMenuBuilder::parse('menu.xml', $theme), $content);
        $content = str_replace('{MENUTOP}', AdiantiMenuBuilder::parseNavBar('menu-top.xml', $theme), $content);
        $content = str_replace('{MENUBOTTOM}', AdiantiMenuBuilder::parseNavBar('menu-bottom.xml', $theme), $content);
    }
}
else
{
    if (isset($ini['general']['public_view']) && $ini['general']['public_view'] == '1')
    {
        $content = file_get_contents("app/templates/{$theme}/public.html");
        $menu    = AdiantiMenuBuilder::parse('menu-public.xml', $theme);
        $content = str_replace('{MENU}', $menu, $content);
        $content = str_replace('{MENUTOP}', AdiantiMenuBuilder::parseNavBar('menu-top-public.xml', $theme), $content);
        $content = str_replace('{MENUBOTTOM}', AdiantiMenuBuilder::parseNavBar('menu-bottom-public.xml', $theme), $content);
    }
    else
    {
        $content = file_get_contents("app/templates/{$theme}/login.html");
    }
}

$content = ApplicationTranslator::translateTemplate($content);
$content = AdiantiTemplateParser::parse($content);

echo $content;

if (TSession::getValue('logged') OR $public)
{
    if ($class)
    {
        $method = isset($_REQUEST['method']) ? $_REQUEST['method'] : NULL;
        AdiantiCoreApplication::loadPage($class, $method, $_REQUEST);
    }
}
else
{
    if (isset($ini['general']['public_view']) && $ini['general']['public_view'] == '1')
    {
        if (!empty($ini['general']['public_entry']))
        {
            AdiantiCoreApplication::loadPage($ini['general']['public_entry'], '', $_REQUEST);
        }
    }
    else
    {
        AdiantiCoreApplication::loadPage('LoginForm', '', $_REQUEST);
    }
}
