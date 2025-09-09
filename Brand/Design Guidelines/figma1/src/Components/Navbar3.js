import React from 'react'
import './Navbar3.css'
import ImgAsset from '../public'
import undefined from "./undefined"
export default function Navbar3 () {
	return (
		<div className='Navbar3_Navbar3'>
			<div className='Container'>
				<div className='Column'>
					<div className='Column_1'>
						<span className='LinkOne'>Link One</span>
						<span className='LinkTwo'>Link Two</span>
						<span className='LinkThree'>Link Three</span>
						<div className='NavLinkDropdown'>
							<span className='LinkFour'>Link Four</span>
							<div className='ChevronDown'>
								<img className='Vector' src = {ImgAsset.Navbar3_Vector} />
							</div>
						</div>
					</div>
				</div>
				<div className='Column_2'>
					<div className='logo'>
						<img className='Vector_1' src = {ImgAsset.Navbar3_Vector_1} />
						<img className='Vector_2' src = {ImgAsset.Navbar3_Vector_2} />
						<img className='Vector_3' src = {ImgAsset.Navbar3_Vector_3} />
						<img className='Vector_4' src = {ImgAsset.Navbar3_Vector_4} />
					</div>
				</div>
				<div className='Column_3'>
					<undefined className='Button'/>
				</div>
			</div>
		</div>
	)
}