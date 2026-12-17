<?php // lint >= 8.0

namespace LivePropTest;

use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;

#[\Attribute]
class OtherAttribute
{
}

abstract class BaseComponent
{
	#[LiveProp]
	public string $parentProp;
}

#[AsLiveComponent]
class EditProduct extends BaseComponent
{
	#[LiveProp]
	public Product $product;

	#[LiveProp(writable: true)]
	public string $query;

	public string $notALiveProp;

	#[OtherAttribute]
	public string $otherAttribute;

	#[LiveProp]
	private string $privateLiveProp;

	public function getName(): string
	{
		return $this->product->getName() . $this->query . $this->notALiveProp . $this->otherAttribute . $this->privateLiveProp;
	}
}

class Product
{
	public function getName(): string
	{
		return 'product';
	}
}
