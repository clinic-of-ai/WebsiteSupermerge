import React from 'react'
import './Banners7.css'
import ImgAsset from '../public'
import undefined from "./undefined"
export default function Banners7 () {
	return (
		<div className='Banners7_Banners7'>
			<div className='Container'>
				<div className='Content'>
					<div className='Content_1'>
						<undefined className='IconRelume'/>
						<div className='Content_2'>
							<span className='Mediumlengthbannerheadinggoeshere'>Medium length banner heading goes here</span>
							<span className='Loremipsumdolorsitametconsecteturadipiscingelit'>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</span>
						</div>
					</div>
					<undefined className='Button'/>
				</div>
				<div className='Actions'>
					<div className='Icon'>
						<img className='Vector' src = {ImgAsset.Banners7_Vector} />
					</div>
				</div>
			</div>
		</div>
	)
}