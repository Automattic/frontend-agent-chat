<?php
/**
 * Minimal Agents API execution principal stub for pure-PHP smoke tests.
 *
 * @package FrontendAgentChat
 */

namespace AgentsAPI\AI;

/**
 * Stub mirroring the from_array()/to_array() contract of the Agents API class.
 */
final class WP_Agent_Execution_Principal {
	/**
	 * Principal fields.
	 *
	 * @param array $fields Principal fields.
	 */
	private function __construct( private array $fields ) {}

	/**
	 * Build a principal from fields.
	 *
	 * @param array $principal Principal fields.
	 * @return self
	 */
	public static function from_array( array $principal ): self {
		return new self( $principal );
	}

	/**
	 * Export principal fields.
	 *
	 * @return array
	 */
	public function to_array(): array {
		return $this->fields;
	}
}
