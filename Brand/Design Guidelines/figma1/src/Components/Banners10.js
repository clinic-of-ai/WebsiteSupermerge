import React from 'react'
import './Banners10.css'
import ImgAsset from '../public'
export default function Banners10 () {
	return (
		<div className='Banners10_Banners10'>
			<div className='Container'>
				<div className='Content'>
					<span className='Mediumlengthbannerheadingwithlinkgoeshere'>Medium length banner heading with link goes here</span>
				</div>
				<div className='Icon'>
					<img className='Vector' src = {ImgAsset.Banners10_Vector} />
				</div>
			</div>
		</div>
	)
}