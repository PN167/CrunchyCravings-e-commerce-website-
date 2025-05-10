<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * StoreLocations Model
 *
 * @property \App\Model\Table\OrdersTable&\Cake\ORM\Association\HasMany $Orders
 *
 * @method \App\Model\Entity\StoreLocation newEmptyEntity()
 * @method \App\Model\Entity\StoreLocation newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\StoreLocation> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\StoreLocation get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\StoreLocation findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\StoreLocation patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\StoreLocation> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\StoreLocation|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\StoreLocation saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\StoreLocation>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\StoreLocation>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\StoreLocation>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\StoreLocation> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\StoreLocation>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\StoreLocation>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\StoreLocation>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\StoreLocation> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class StoreLocationsTable extends Table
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

        $this->setTable('store_locations');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->hasMany('Orders', [
            'foreignKey' => 'store_location_id',
        ]);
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
            ->scalar('name')
            ->maxLength('name', 255)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
            ->scalar('address')
            ->maxLength('address', 255)
            ->requirePresence('address', 'create')
            ->notEmptyString('address');

        $validator
            ->scalar('phone')
            ->maxLength('phone', 50)
            ->allowEmptyString('phone');

        $validator
            ->scalar('business_hours')
            ->allowEmptyString('business_hours');

        $validator
            ->boolean('active')
            ->allowEmptyString('active');

        return $validator;
    }
}
