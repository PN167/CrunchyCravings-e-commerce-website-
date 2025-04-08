<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ProductLabelAssociations Model
 *
 * @property \App\Model\Table\ProductsTable&\Cake\ORM\Association\BelongsTo $Products
 * @property \App\Model\Table\ProductLabelsTable&\Cake\ORM\Association\BelongsTo $Labels
 *
 * @method \App\Model\Entity\ProductLabelAssociation newEmptyEntity()
 * @method \App\Model\Entity\ProductLabelAssociation newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\ProductLabelAssociation> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ProductLabelAssociation get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\ProductLabelAssociation findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\ProductLabelAssociation patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\ProductLabelAssociation> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\ProductLabelAssociation|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\ProductLabelAssociation saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\ProductLabelAssociation>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductLabelAssociation>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ProductLabelAssociation>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductLabelAssociation> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ProductLabelAssociation>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductLabelAssociation>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ProductLabelAssociation>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductLabelAssociation> deleteManyOrFail(iterable $entities, array $options = [])
 */
class ProductLabelAssociationsTable extends Table
{
    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('product_label_associations');
        $this->setDisplayField(['product_id', 'label_id']);
        $this->setPrimaryKey(['product_id', 'label_id']);

        $this->belongsTo('Products', [
            'foreignKey' => 'product_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Labels', [
            'foreignKey' => 'label_id',
            'className' => 'ProductLabels',
            'joinType' => 'INNER',
        ]);
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['product_id'], 'Products'), ['errorField' => 'product_id']);
        $rules->add($rules->existsIn(['label_id'], 'Labels'), ['errorField' => 'label_id']);

        return $rules;
    }
}
