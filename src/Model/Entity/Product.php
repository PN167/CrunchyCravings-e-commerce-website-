<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Product Entity
 *
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property string $price
 * @property int|null $stock_quantity
 * @property string|null $image_url
 * @property string|null $energy
 * @property string|null $protein
 * @property string|null $fat
 * @property string|null $sugars
 * @property string|null $ingredients
 *
 *
 * @property \App\Model\Entity\ProductLabelAssociation[] $product_label_associations
 * @property \App\Model\Entity\ProductLabel[] $product_labels
 */
class Product extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'name' => true,
        'description' => true,
        'price' => true,
        'stock_quantity' => true,
        'image_url' => true,
        'energy' => true,
        'protein' => true,
        'fat' => true,
        'sugars' => true,
        'ingredients' => true,
        'product_label_associations' => true,
        'product_labels' => true, // Allow mass-assignment of associated labels,
        'recommended_product_name' => true,
        'recommended_product_description' => true,
        'recommended_product_image' => true,
    ];

    /**
     * Define the many-to-many relationship with ProductLabels.
     *
     * @var array<string, string>
     */
    protected $_associations = [
        'ProductLabels' => [
            'type' => 'belongsToMany',
            'target' => 'App\Model\Table\ProductLabelsTable',
            'joinTable' => 'product_label_associations',
            'foreignKey' => 'product_id',
            'through' => 'App\Model\Table\ProductLabelAssociationsTable'
        ]
    ];
}
