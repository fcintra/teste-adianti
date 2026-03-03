<?php
/**
 * Product REST Service
 * 
 * @package    service
 * @subpackage rest
 * @author     Anycar Test
 */
use Adianti\Service\AdiantiRecordService;

class ProductRestService extends AdiantiRecordService
{
    const DATABASE      = 'database';
    const ACTIVE_RECORD = 'Product';
    const ATTRIBUTES    = ['id', 'description', 'price', 'stock', 'created_at'];
    const REST_KEY      = 'anycar_rest_key_2024';
}
