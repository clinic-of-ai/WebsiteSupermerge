import React from 'react'
import './graphic.css'
import ImgAsset from '../public'
export default function Graphic () {
	return (
		<div className='graphic_graphic'>
			<img className='graphic_1' src = {ImgAsset.graphic_graphic_1} />
		</div>
	)
}