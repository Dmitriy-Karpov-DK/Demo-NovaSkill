<?php

namespace Medusa\DataBase;

use InvalidArgumentException;
use RuntimeException;

class PDO extends \PDO
{
    public function __construct(
        string $dbname,
        string $username,
        string $password,
        string $type = 'mysql',
        string $host = 'localhost',
        int    $port = 3306,
        string $charset = 'utf8',
        ?array $options = null
    )
    {
        $dsn = "{$type}:host={$host};port={$port};charset={$charset};dbname={$dbname};";

        parent::__construct($dsn, $username, $password, $options);
    }

    public function execute(string $query, ?array $data = null)
    {
        $data = $data ?? [];
        $preparedData = $this->buildPreparedData($data);

        $queryContext = $this->applyMasks($query, $data, $preparedData);
        $query = $queryContext['query'];

        $bindData = $data;
        unset($bindData['columns'], $bindData['values'], $bindData['data'], $bindData['list']);

        $bindData = array_merge($bindData, $queryContext['maskBindings']);

        $placeholders = $this->extractPlaceholders($query);
        $bindings = $this->splitBindings($bindData);

        if (!$placeholders['hasNamed'] && !$placeholders['hasPositional']) {
            if (!empty($bindings['named']) || !empty($bindings['positional'])) {
                throw new InvalidArgumentException('Bindings were provided, but query has no placeholders');
            }

            return $this->query($query);
        }

        if ($placeholders['hasNamed']) {
            if (!empty($bindings['positional'])) {
                throw new InvalidArgumentException('Named placeholders require named bindings only');
            }

            return $this->executeNamedQuery($query, $placeholders['named'], $bindings['named']);
        }

        if (!empty($bindings['named'])) {
            throw new InvalidArgumentException('Positional placeholders require positional bindings only');
        }

        return $this->executePositionalQuery(
            $query,
            $placeholders['positionalCount'],
            $bindings['positional']
        );
    }

    private function buildPreparedData(array $data): array
    {
        $columns = [];
        $values = [];

        if (
            isset($data['columns'], $data['values'])
            && is_array($data['columns']) && is_array($data['values'])
        ) {
            $columns = $data['columns'];
            $values = $data['values'];
        } elseif (!empty($data['data']) && is_array($data['data'])) {
            $columns = array_keys($data['data']);
            $values = array_values($data['data']);
        }

        if ((!empty($columns) || !empty($values)) && count($columns) !== count($values)) {
            throw new InvalidArgumentException('columns and values count mismatch');
        }

        if (empty($columns) || empty($values)) {
            return [];
        }

        $pairs = array_combine($columns, $values);

        return array_filter($pairs, static fn($value): bool => !is_array($value));
    }

    private function applyMasks(string $query, array $data, array $preparedData): array
    {
        $this->validateUnknownMasks($query);

        preg_match_all('/\?(c|v|d|l)\b/', $query, $supportedMaskMatches);

        $supportedMasks = array_values(array_unique($supportedMaskMatches[1] ?? []));
        $hasMaskColumns = in_array('c', $supportedMasks, true);
        $hasMaskValues = in_array('v', $supportedMasks, true);
        $hasMaskData = in_array('d', $supportedMasks, true);
        $hasMaskList = in_array('l', $supportedMasks, true);

        $maskBindings = [];

        if ($hasMaskColumns xor $hasMaskValues) {
            throw new InvalidArgumentException('SQL masks ?c and ?v must be used together');
        }

        if ($hasMaskColumns && $hasMaskValues) {
            if (empty($preparedData)) {
                throw new InvalidArgumentException('SQL masks ?c and ?v require non-empty data');
            }

            $identifierKeys = array_map(
                fn($key): string => $this->validateIdentifier((string)$key),
                array_keys($preparedData)
            );

            $query = str_replace(
                ['?c', '?v'],
                [
                    implode(', ', $identifierKeys),
                    ':' . implode(', :', $identifierKeys),
                ],
                $query
            );

            $maskBindings = array_merge($maskBindings, $preparedData);
        }

        if ($hasMaskData) {
            if (empty($preparedData)) {
                throw new InvalidArgumentException('SQL mask ?d requires non-empty data');
            }

            $replace = [];

            foreach ($preparedData as $key => $value) {
                $identifier = $this->validateIdentifier((string)$key);

                $replace[] = "{$identifier} = :{$identifier}";
            }

            $query = str_replace('?d', implode(', ', $replace), $query);

            $maskBindings = array_merge($maskBindings, $preparedData);
        }

        if ($hasMaskList) {
            if (!isset($data['list']) || !is_array($data['list'])) {
                throw new InvalidArgumentException('SQL mask ?l requires array list');
            }

            $listData = array_values(array_filter(
                $data['list'],
                static fn($value): bool => !is_array($value)
            ));

            if (empty($listData)) {
                throw new InvalidArgumentException('SQL mask ?l requires non-empty data');
            }

            $query = str_replace('?l', implode(', ', array_fill(0, count($listData), '?')), $query);

            $maskBindings = array_merge($maskBindings, $listData);
        }

        return [
            'query' => $query,
            'maskBindings' => $maskBindings,
        ];
    }

    private function validateIdentifier(string $identifier): string
    {
        $identifier = trim($identifier);

        if ($identifier === '' || !preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $identifier)) {
            throw new InvalidArgumentException("Invalid identifier: {$identifier}");
        }

        return $identifier;
    }

    private function validateUnknownMasks(string $query): void
    {
        $knownMasks = ['c', 'v', 'd', 'l'];

        preg_match_all('/\?([a-zA-Z_][a-zA-Z0-9_]*)/', $query, $maskMatches);

        if (empty($maskMatches[1])) {
            return;
        }

        $maskCandidates = array_values(array_unique($maskMatches[1]));

        foreach ($maskCandidates as $mask) {
            if (!in_array($mask, $knownMasks, true)) {
                throw new InvalidArgumentException('Unknown SQL mask: ?' . $mask);
            }
        }
    }

    private function extractPlaceholders(string $query): array
    {
        preg_match_all('/(^|[^:]):([a-zA-Z_][a-zA-Z0-9_]*)/', $query, $namedMatches);
        preg_match_all('/\?(?![a-zA-Z])/', $query, $positionalMatches);

        $named = !empty($namedMatches[2])
            ? array_values(array_unique($namedMatches[2]))
            : [];
        $positionalCount = count($positionalMatches[0] ?? []);
        $hasNamed = !empty($named);
        $hasPositional = $positionalCount > 0;

        if ($hasNamed && $hasPositional) {
            throw new InvalidArgumentException('SQL query mixes named and positional placeholders');
        }

        return [
            'named' => $named,
            'positionalCount' => $positionalCount,
            'hasNamed' => $hasNamed,
            'hasPositional' => $hasPositional,
        ];
    }

    private function splitBindings(array $bindData): array
    {
        $named = [];
        $positional = [];

        foreach ($bindData as $key => $value) {
            if (is_int($key) || (is_string($key) && ctype_digit($key))) {
                $positional[] = $value;

                continue;
            }

            $name = ltrim(trim((string)$key), ':');

            if ($name === '') {
                throw new InvalidArgumentException('Empty named parameter key');
            }

            $named[$name] = $value;
        }

        return [
            'named' => $named,
            'positional' => $positional,
        ];
    }

    private function executeNamedQuery(string $query, array $namedPlaceholders, array $namedBindValues): \PDOStatement
    {
        $missing = array_values(array_diff($namedPlaceholders, array_keys($namedBindValues)));
        $extra = array_values(array_diff(array_keys($namedBindValues), $namedPlaceholders));

        if (!empty($missing)) {
            $missingAsPlaceholders = array_map(
                static fn(string $name): string => ':' . $name,
                $missing
            );

            throw new InvalidArgumentException(
                'Missing named bindings: ' . implode(', ', $missingAsPlaceholders)
            );
        }

        if (!empty($extra)) {
            $extraAsPlaceholders = array_map(
                static fn(string $name): string => ':' . $name,
                $extra
            );

            throw new InvalidArgumentException(
                'Extra named bindings: ' . implode(', ', $extraAsPlaceholders)
            );
        }

        $stmt = $this->prepareStatement($query);

        foreach ($namedPlaceholders as $name) {
            $this->bindValue($stmt, ':' . $name, $namedBindValues[$name]);
        }

        $stmt->execute();

        return $stmt;
    }

    private function executePositionalQuery(string $query, int $placeholdersCount, array $positionalBindValues): \PDOStatement
    {
        if ($placeholdersCount !== count($positionalBindValues)) {
            throw new InvalidArgumentException('Positional bindings count mismatch');
        }

        $stmt = $this->prepareStatement($query);

        foreach ($positionalBindValues as $index => $value) {
            $this->bindValue($stmt, $index + 1, $value);
        }

        $stmt->execute();

        return $stmt;
    }

    private function prepareStatement(string $query): \PDOStatement
    {
        $stmt = $this->prepare($query);

        if (!$stmt instanceof \PDOStatement) {
            throw new RuntimeException('Failed to prepare SQL statement');
        }

        return $stmt;
    }

    private function bindValue(\PDOStatement $stmt, string|int $parameter, mixed $value): void
    {
        $normalizedValue = is_string($value) ? trim($value) : $value;

        $stmt->bindValue(
            $parameter,
            $normalizedValue,
            $this->resolvePdoType($value)
        );
    }

    private function resolvePdoType(mixed $value): int
    {
        if (is_null($value)) {
            return \PDO::PARAM_NULL;
        }

        if (is_bool($value)) {
            return \PDO::PARAM_BOOL;
        }

        if (is_int($value)) {
            return \PDO::PARAM_INT;
        }

        return \PDO::PARAM_STR;
    }
}
