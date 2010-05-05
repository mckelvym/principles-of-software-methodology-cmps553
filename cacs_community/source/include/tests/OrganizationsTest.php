<?php
include_once INCLUDE_PATH.'common.php';

/**
 * Include PHPUnit Framework
 */
require_once 'PHPUnit/Framework.php';

/**
 * Test suite for organizations.
 * @author Mark McKelvy
 * @date Mar 30, 2010
 */
class OrganizationsTest extends PHPUnit_Framework_TestCase
{
	protected $orgs;
	
	public function setUp()
	{
		$this->orgs = array(
			array(
				'Name' => 'ieee',
				'Desc' => 'for ieee people',
				'Tags' => 'ieee, cs'
			),
			array(
				'Name' => 'acm',
				'Desc' => 'for acm people',
				'Tags' => 'acm, cs'
			),
			array(
				'Name' => 'sga',
				'Desc' => 'for sga people',
				'Tags' => 'sga'
			)
		);	
	}
	
	public function testOrganizationAdd()
	{
		global $db;
		foreach ($this->orgs as $org)
		{
			$this->assertTrue(addOrganization($db, $org));
			$this->assertTrue(organizationExists($db, $org['Name']));
		}
	}
	
	/**
	 * @depends testOrganizationAdd
	 */
	public function testOrganizationChangeAndGet()
	{
		global $db;
		foreach ($this->orgs as $org)
		{
			$this->assertTrue(
				setOrganizationInfo(
					$db, $org['Name'], array('Desc' => $org['Desc']."x", 'Tags' => $org['Tags']."y")
			));
			
			$d = getOrganizationInfo($db, $org['Name']);
			
			foreach(array('Desc' => $org['Desc']."x", 'Tags' => $org['Tags']."y") as $key => $val)
			{
				$this->assertEquals($d[$key], $val);
			}
			$this->assertTrue(
				setOrganizationInfo(
					$db, $org['Name'], array('Desc' => $org['Desc'], 'Tags' => $org['Tags'])
			));
		}
	}
	
	/**
	 * @depends testOrganizationChangeAndGet
	 */
	public function testGetOrganizations()
	{
		global $db;
		$organizations = getOrganizations($db);
		foreach ($organizations as $org)
		{
			$found = false;
			foreach ($this->orgs as $an_org)
			{
				$all_match = true;
				foreach($an_org as $key => $val)
				{
					if ($val != $org[$key])
					{
						$all_match = false;
						break;
					}
				}
				if ($all_match)
				{
					$found = true;
					break;
				}
			}	
			$this->assertTrue($found);
		}
	}
	
	/**
	 * @depends testGetOrganizations
	 */
	public function testOrganizationRemove()
	{
		global $db;
		foreach ($this->orgs as $org)
		{
			$this->assertTrue(removeOrganization($db, $org['Name']));
			$this->assertFalse(organizationExists($db, $org['Name']));			
		}
	}
}

?>