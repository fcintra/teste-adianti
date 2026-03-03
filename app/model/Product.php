<?php
/**
 * Product
 *
 * @version    1.0
 * @package    model
 * @author     Anycar Test
 */
class Product extends TRecord
{
    const TABLENAME = 'products';
    const PRIMARYKEY = 'id';
    const IDPOLICY = 'serial';
    
    /**
     * Constructor method
     */
    public function __construct($id = NULL)
    {
        parent::__construct($id);
        parent::addAttribute('description');
        parent::addAttribute('price');
        parent::addAttribute('stock');
        parent::addAttribute('created_at');
        
        // Define created_at se for novo registro
        if (empty($id) && empty($this->created_at)) {
            $this->created_at = date('Y-m-d H:i:s');
        }
    }
    
    /**
     * Valida os dados antes de salvar
     * 
     * @return void
     * @throws Exception
     */
    public function beforeStore()
    {
        try {
            // Define created_at se for novo registro
            if (empty($this->id) && empty($this->created_at)) {
                $this->created_at = date('Y-m-d H:i:s');
            }
            
            // Valida descrição
            if (empty($this->description)) {
                throw new Exception('A descrição do produto é obrigatória');
            }
            
            // Valida preço
            if (!isset($this->price) || $this->price < 0) {
                throw new Exception('O preço deve ser um valor positivo');
            }
            
            // Valida estoque
            if (!isset($this->stock) || $this->stock < 0) {
                throw new Exception('O estoque deve ser um valor positivo ou zero');
            }
        } catch (Exception $oException) {
            throw new Exception('Erro de validação: ' . $oException->getMessage());
        }
    }
}
