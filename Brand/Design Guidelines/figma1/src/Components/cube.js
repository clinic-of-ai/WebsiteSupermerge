import React from 'react'
import './cube.css'
import ImgAsset from '../public'
export default function Cube () {
	return (
		<div className='cube_cube'>
			<img className='cube_1' src = {ImgAsset.cube_cube_1} />
		</div>
	)
}