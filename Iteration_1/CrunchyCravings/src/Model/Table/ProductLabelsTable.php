<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ProductLabels Model
 *
 * @method \App\Model\Entity\ProductLabel newEmptyEntity()
 * @method \App\Model\Entity\ProductLabel newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\ProductLabel> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ProductLabel get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\ProductLabel findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\ProductLabel patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\ProductLabel> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\ProductLabel|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\ProductLabel saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\ProductLabel>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductLabel>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ProductLabel>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductLabel> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ProductLabel>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductLabel>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ProductLabel>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductLabel> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class ProductLabelsTable extends Table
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

        $this->setTable('product_labels');
        $this->setDisplayField('label_name');
        $this->setPrimaryKey('id');
        $this->belongsToMany('Products', [
            'foreignKey' => 'label_id',
            'targetForeignKey' => 'product_id',
            'joinTable' => 'product_label_associations',
        ]);
        $this->addBehavior('Timestamp');
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('label_name')
            ->maxLength('label_name', 255)
            ->requirePresence('label_name', 'create')
            ->notEmptyString('label_name');

        $validator
            ->scalar('label_description')
            ->allowEmptyString('label_description');

        return $validator;
    }
}
